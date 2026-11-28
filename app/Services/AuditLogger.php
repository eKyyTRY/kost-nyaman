<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Contract;
use App\Models\Payment;
use App\Models\Penghuni;
use App\Models\Property;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class AuditLogger
{
    /**
     * Catat satu peristiwa ke rantai audit.
     */
    public static function record(
        string $action,
        string $module,
        string $description,
        ?Model $subject = null,
        ?array $before = null,
        ?array $after = null,
        ?int $propertyId = null,
        ?User $actor = null,
    ): AuditLog {
        $actor ??= auth()->user();
        $previous = AuditLog::query()->latest('id')->value('hash_self');
        $createdAt = now();

        $payload = [
            'actor_id' => $actor?->getKey(),
            'actor_name' => $actor?->name,
            'actor_role' => $actor?->role,
            'action' => $action,
            'module' => $module,
            'subject_type' => $subject !== null ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'property_id' => $propertyId ?? self::propertyIdFor($subject),
            'description' => $description,
            'before' => $before !== null ? self::canonicalize($before) : null,
            'after' => $after !== null ? self::canonicalize($after) : null,
            'ip_address' => app()->runningInConsole() ? null : request()->ip(),
            'user_agent' => app()->runningInConsole() ? null : Str::limit((string) request()->userAgent(), 500),
            'created_at' => $createdAt->toDateTimeString(),
        ];

        $payload['hash_prev'] = $previous;
        $payload['hash_self'] = self::hash($payload, $previous);

        return AuditLog::create($payload);
    }

    /**
     * Periksa ulang seluruh rantai hash.
     *
     * @return array{checked: int, broken: array<int>}
     */
    public static function verifyChain(): array
    {
        $previous = null;
        $checked = 0;
        $broken = [];

        foreach (AuditLog::query()->orderBy('id')->cursor() as $log) {
            $payload = self::payloadFrom($log);
            $expected = self::hash($payload, $previous);

            if (! hash_equals($expected, (string) $log->hash_self) || $log->hash_prev !== $previous) {
                $broken[] = $log->id;
            }

            $previous = $log->hash_self;
            $checked++;
        }

        return ['checked' => $checked, 'broken' => $broken];
    }

    private static function hash(array $payload, ?string $previous): string
    {
        $content = [
            'actor_id' => $payload['actor_id'],
            'actor_name' => $payload['actor_name'],
            'actor_role' => $payload['actor_role'],
            'action' => $payload['action'],
            'module' => $payload['module'],
            'subject_type' => $payload['subject_type'],
            'subject_id' => $payload['subject_id'],
            'property_id' => $payload['property_id'],
            'description' => $payload['description'],
            'before' => $payload['before'],
            'after' => $payload['after'],
            'ip_address' => $payload['ip_address'],
            'user_agent' => $payload['user_agent'],
            'created_at' => $payload['created_at'],
        ];

        return hash('sha256', self::json($content).($previous ?? ''));
    }

    /**
     * @return array<string, mixed>
     */
    private static function payloadFrom(AuditLog $log): array
    {
        return [
            'actor_id' => $log->actor_id,
            'actor_name' => $log->actor_name,
            'actor_role' => $log->actor_role,
            'action' => $log->action,
            'module' => $log->module,
            'subject_type' => $log->subject_type,
            'subject_id' => $log->subject_id,
            'property_id' => $log->property_id,
            'description' => $log->description,
            'before' => $log->before,
            'after' => $log->after,
            'ip_address' => $log->ip_address,
            'user_agent' => $log->user_agent,
            'created_at' => $log->created_at?->toDateTimeString(),
        ];
    }

    private static function json(array $payload): string
    {
        return (string) json_encode(
            self::canonicalize($payload),
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES,
        );
    }

    /**
     * Urutkan key agar hash tetap sama setelah data disimpan dan dibaca kembali.
     *
     * @return array<string, mixed>
     */
    private static function canonicalize(array $value): array
    {
        foreach ($value as $key => $item) {
            if (is_array($item)) {
                $value[$key] = self::canonicalize($item);
            } elseif (is_float($item)) {
                $value[$key] = (string) $item;
            }
        }

        if (! array_is_list($value)) {
            ksort($value);
        }

        return $value;
    }

    private static function propertyIdFor(?Model $subject): ?int
    {
        return match (true) {
            $subject instanceof Property => $subject->getKey(),
            $subject instanceof Room => $subject->property_id,
            $subject instanceof Contract => $subject->property_id,
            $subject instanceof Payment => $subject->contract?->property_id,
            $subject instanceof Penghuni => $subject->activeContract?->property_id,
            default => null,
        };
    }
}
