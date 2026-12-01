<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use DateTimeInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public const ALLOWED_FIELDS = [
        'name',
        'email',
        'phone',
        'address',
        'role',
        'transaction_number',
        'customer_id',
        'user_id',
        'weight',
        'price_per_kg',
        'laundry_cost',
        'clothing_cost',
        'grand_total',
        'status',
        'estimated_ready_at',
        'transaction_id',
        'clothing_type_id',
        'quantity',
        'price',
        'subtotal',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'midtrans_payment_type',
        'amount_paid',
        'change',
        'payment_method',
        'paid_at',
    ];

    public function log(
        string $activity,
        string $description,
        ?Model $subject = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $actor = null,
    ): ActivityLog {
        $userId = $actor !== null
            ? ($actor->exists ? $actor->getKey() : null)
            : Auth::id();

        return $this->createLog($userId, $activity, $description, $subject, $oldValues, $newValues);
    }

    public function logSystem(
        string $activity,
        string $description,
        ?Model $subject = null,
        ?array $oldValues = null,
        ?array $newValues = null,
    ): ActivityLog {
        return $this->createLog(null, $activity, $description, $subject, $oldValues, $newValues);
    }

    private function createLog(
        int|string|null $userId,
        string $activity,
        string $description,
        ?Model $subject,
        ?array $oldValues,
        ?array $newValues,
    ): ActivityLog {
        return ActivityLog::create([
            'user_id' => $userId,
            'activity' => $activity,
            'description' => $description,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'old_values' => $this->sanitizeValues($oldValues),
            'new_values' => $this->sanitizeValues($newValues),
        ]);
    }

    private function sanitizeValues(?array $values): ?array
    {
        if ($values === null || $values === []) {
            return null;
        }

        $sanitized = [];

        foreach ($values as $key => $value) {
            if (! is_string($key) || ! in_array($key, self::ALLOWED_FIELDS, true)) {
                continue;
            }

            if ($value instanceof DateTimeInterface) {
                $sanitized[$key] = $value->format('Y-m-d H:i:s');
                continue;
            }

            if ($value === null) {
                $sanitized[$key] = null;
                continue;
            }

            if (is_scalar($value)) {
                if (is_float($value) && ! is_finite($value)) {
                    continue;
                }

                $sanitized[$key] = $value;
            }
        }

        return $sanitized === [] ? null : $sanitized;
    }
}
