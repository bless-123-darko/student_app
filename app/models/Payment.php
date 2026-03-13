<?php

namespace App\Models;

use App\Core\Model;

class Payment extends Model
{
    protected string $table = 'payments';

    public function findByRef(string $ref): array|false
    {
        return $this->findBy('transaction_reference', $ref);
    }

    public function findByOrder(int $orderId): array|false
    {
        return $this->findBy('order_id', $orderId);
    }

    public function markSuccess(int $id, array $providerResponse): bool
    {
        return $this->update($id, [
            'status'            => 'success',
            'provider_response' => json_encode($providerResponse),
            'paid_at'           => date('Y-m-d H:i:s'),
        ]);
    }

    public function markFailed(int $id): bool
    {
        return $this->update($id, ['status' => 'failed']);
    }
}
