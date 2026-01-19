<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;

trait Auditable
{
    protected static function bootAuditable(): void
    {
        static::created(function ($model): void {
            $model->writeAudit('created', [
                'after' => $model->getAttributes(),
            ]);
        });

        static::updated(function ($model): void {
            $changes = $model->getChanges();
            if (!$changes) {
                return;
            }

            $before = [];
            foreach ($changes as $key => $value) {
                $before[$key] = $model->getOriginal($key);
            }

            $model->writeAudit('updated', [
                'before' => $before,
                'after' => $changes,
            ]);
        });

        static::deleted(function ($model): void {
            $model->writeAudit('deleted', [
                'before' => $model->getOriginal(),
            ]);
        });
    }

    protected function writeAudit(string $action, array $changes): void
    {
        $changes = $this->stripAuditExcluded($changes);

        $request = app()->bound('request') ? request() : null;

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => $this->getMorphClass(),
            'auditable_id' => (string) $this->getKey(),
            'changes' => $changes,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'created_at' => now(),
        ]);
    }

    protected function stripAuditExcluded(array $changes): array
    {
        $exclude = $this->auditExclude();
        if (!$exclude) {
            return $changes;
        }

        foreach ($changes as $bucket => $values) {
            if (!is_array($values)) {
                continue;
            }

            foreach ($exclude as $field) {
                unset($changes[$bucket][$field]);
            }
        }

        return $changes;
    }

    protected function auditExclude(): array
    {
        if (property_exists($this, 'auditExclude')) {
            return (array) $this->auditExclude;
        }

        return [];
    }
}
