<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Records important business events to the activity_logs table (admin-visible audit
 * trail) and to the application log. Sensitive keys are always stripped.
 */
class ActivityLogger
{
    /** Keys that must never be persisted or logged. */
    private const SENSITIVE_KEYS = [
        'password', 'password_confirmation', 'current_password', 'token', 'remember_token',
        'secret', 'key_secret', 'webhook_secret', 'signature', 'razorpay_signature',
        'card', 'cvv', 'otp', 'api_key',
    ];

    public function log(string $action, ?Model $subject = null, array $properties = [], ?User $actor = null): ActivityLog
    {
        $actor ??= auth()->user();
        $request = request();
        $properties = $this->sanitize($properties);

        $log = new ActivityLog([
            'action' => $action,
            'properties' => $properties ?: null,
            'ip_address' => $request?->ip(),
            'user_agent' => Str::limit((string) $request?->userAgent(), 250, ''),
        ]);
        $log->user_id = $actor?->getKey();
        if ($subject) {
            $log->subject()->associate($subject);
        }
        $log->save();

        Log::info('activity.'.$action, array_filter([
            'user_id' => $actor?->getKey(),
            'subject' => $subject ? class_basename($subject).'#'.$subject->getKey() : null,
            'properties' => $properties ?: null,
        ]));

        return $log;
    }

    private function sanitize(array $properties): array
    {
        foreach ($properties as $key => $value) {
            if (is_string($key) && $this->isSensitive($key)) {
                Arr::forget($properties, $key);

                continue;
            }
            if (is_array($value)) {
                $properties[$key] = $this->sanitize($value);
            }
        }

        return $properties;
    }

    private function isSensitive(string $key): bool
    {
        $key = strtolower($key);

        foreach (self::SENSITIVE_KEYS as $needle) {
            if (str_contains($key, $needle)) {
                return true;
            }
        }

        return false;
    }
}
