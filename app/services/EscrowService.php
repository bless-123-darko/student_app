<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Wallet;
use App\Models\Notification;

class EscrowService
{
    private Order        $orderModel;
    private Wallet       $walletModel;
    private Notification $notifModel;

    public function __construct()
    {
        $this->orderModel  = new Order();
        $this->walletModel = new Wallet();
        $this->notifModel  = new Notification();
    }

    /**
     * Called when payment is confirmed — hold funds in escrow
     */
    public function hold(int $orderId): void
    {
        $order = $this->orderModel->find($orderId);
        if (!$order) return;

        $this->orderModel->update($orderId, [
            'status'        => 'paid',
            'escrow_status' => 'held',
        ]);

        $this->walletModel->hold($order['seller_id'], (float) $order['total_amount'], $orderId);

        $this->notifModel->send(
            $order['seller_id'],
            'order_paid',
            'New Order Received',
            "Order #{$orderId} has been paid. Funds are held in escrow.",
            ['order_id' => $orderId]
        );
        $this->notifModel->send(
            $order['buyer_id'],
            'payment_confirmed',
            'Payment Confirmed',
            "Your payment for order #{$orderId} was successful.",
            ['order_id' => $orderId]
        );
    }

    /**
     * Called when buyer confirms delivery — release funds to seller
     */
    public function release(int $orderId, int $requestedBy): bool
    {
        $order = $this->orderModel->find($orderId);
        if (!$order || $order['buyer_id'] !== $requestedBy) return false;
        if ($order['escrow_status'] !== 'held') return false;

        $config      = require BASE_PATH . '/config/app.php';
        $commission  = (float) $order['total_amount'] * $config['commission_rate'];
        $sellerPays  = (float) $order['total_amount'] - $commission;

        $this->orderModel->beginTransaction();
        try {
            $this->orderModel->update($orderId, [
                'status'        => 'delivered',
                'escrow_status' => 'released',
                'commission'    => $commission,
            ]);
            $this->walletModel->release($order['seller_id'], $sellerPays, $orderId);

            $this->notifModel->send(
                $order['seller_id'],
                'escrow_released',
                'Funds Released',
                "₦" . number_format($sellerPays, 2) . " has been released to your wallet for order #{$orderId}.",
                ['order_id' => $orderId]
            );
            $this->orderModel->commit();
            return true;
        } catch (\Throwable $e) {
            $this->orderModel->rollBack();
            return false;
        }
    }

    /**
     * Called when a dispute is raised — freeze funds
     */
    public function freeze(int $orderId): void
    {
        $this->orderModel->update($orderId, [
            'status'        => 'disputed',
            'escrow_status' => 'frozen',
        ]);
    }

    /**
     * Admin releases funds to seller after dispute resolved in seller's favour
     */
    public function releaseToSeller(int $orderId, int $adminId): bool
    {
        $order = $this->orderModel->find($orderId);
        if (!$order || $order['escrow_status'] !== 'frozen') return false;

        $config     = require BASE_PATH . '/config/app.php';
        $commission = (float) $order['total_amount'] * $config['commission_rate'];
        $sellerPays = (float) $order['total_amount'] - $commission;

        $this->orderModel->beginTransaction();
        try {
            $this->orderModel->update($orderId, [
                'status'        => 'delivered',
                'escrow_status' => 'released',
                'commission'    => $commission,
            ]);
            $this->walletModel->release($order['seller_id'], $sellerPays, $orderId);
            $this->orderModel->commit();
            return true;
        } catch (\Throwable $e) {
            $this->orderModel->rollBack();
            return false;
        }
    }

    /**
     * Admin issues a refund to buyer
     */
    public function refundBuyer(int $orderId, int $adminId): bool
    {
        $order = $this->orderModel->find($orderId);
        if (!$order || $order['escrow_status'] !== 'frozen') return false;

        $this->orderModel->beginTransaction();
        try {
            $this->orderModel->update($orderId, [
                'status'        => 'refunded',
                'escrow_status' => 'refunded',
            ]);
            // In production: trigger actual refund via payment gateway
            $this->walletModel->credit($order['buyer_id'], (float) $order['total_amount'], $orderId, "Refund for order #{$orderId}");

            $this->notifModel->send(
                $order['buyer_id'],
                'refund_issued',
                'Refund Issued',
                "A refund of ₦" . number_format($order['total_amount'], 2) . " has been issued for order #{$orderId}.",
                ['order_id' => $orderId]
            );
            $this->orderModel->commit();
            return true;
        } catch (\Throwable $e) {
            $this->orderModel->rollBack();
            return false;
        }
    }
}
