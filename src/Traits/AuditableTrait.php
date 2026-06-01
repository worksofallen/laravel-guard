<?php

namespace Worksofallen\LaravelGuard\Traits;

use Illuminate\Support\Facades\Auth;

trait AuditableTrait
{
    protected array $auditContext = [];
    protected bool $auditEnabled = false;

    /**
     * Enable audit logging for the current model instance.
     */
    public function withAuditLogs(array $context = []): static
    {
        $this->auditEnabled = true;
        $this->auditContext = [
            'module'  => $context['module'] ?? null,
            'remarks' => $context['remarks'] ?? null,
        ];

        // If the model was just created, log it immediately
        if ($this->exists && $this->wasRecentlyCreated) {
            $this->logAuditCreate();
        }

        return $this;
    }

    /**
     * Logs audit entries for created attributes (field by field).
     */
    protected function logAuditCreate(): void
    {
        if (!$this->auditEnabled) {
            return;
        }

        $auditModel = config('laravel-guard.audit_log_model', \Worksofallen\LaravelGuard\Models\AuditLog::class);
        $attributes = $this->getAttributes();

        $ignored = method_exists($this, 'getAuditIgnoredColumns')
            ? $this->getAuditIgnoredColumns()
            : [];

        $map = method_exists($this, 'getAuditVariableMap')
            ? $this->getAuditVariableMap()
            : [];

        foreach ($attributes as $key => $value) {
            if (in_array($key, $ignored, true)) {
                continue;
            }

            $variable = $map[$key] ?? str_replace('_', ' ', $key);

            if (method_exists($this, 'transformAuditValue')) {
                $value = $this->transformAuditValue($key, $value);
            }

            $auditModel::unguarded([
                'morphable_id'        => $this->id,
                'morphable_type'      => $this->getMorphClass(),
                'variable'            => $variable,
                'action'              => $auditModel::TYPE_ACTION_CREATE,
                'from'                => null,
                'to'                  => $value,
                'created_byable_id'   => Auth::id(),
                'created_byable_type' => Auth::user() ? get_class(Auth::user()) : null,
                'module'              => $this->auditContext['module'] ?? null,
                'remarks'             => $this->auditContext['remarks'] ?? null,
            ]);
        }
    }

    /**
     * Logs audit entries for deleted attributes (field by field).
     */
    protected function logAuditDelete(): void
    {
        if (!$this->auditEnabled) {
            return;
        }

        $auditModel = config('laravel-guard.audit_log_model', \Worksofallen\LaravelGuard\Models\AuditLog::class);
        $attributes = $this->getOriginal();

        $ignored = method_exists($this, 'getAuditIgnoredColumns')
            ? $this->getAuditIgnoredColumns()
            : [];

        $map = method_exists($this, 'getAuditVariableMap')
            ? $this->getAuditVariableMap()
            : [];

        foreach ($attributes as $key => $value) {
            if (in_array($key, $ignored, true)) {
                continue;
            }

            $variable = $map[$key] ?? str_replace('_', ' ', $key);

            if (method_exists($this, 'transformAuditValue')) {
                $value = $this->transformAuditValue($key, $value);
            }

            $auditModel::unguarded([
                'morphable_id'        => $this->id,
                'morphable_type'      => $this->getMorphClass(),
                'variable'            => $variable,
                'action'              => 'Delete',
                'from'                => $value,
                'to'                  => null,
                'created_byable_id'   => Auth::id(),
                'created_byable_type' => Auth::user() ? get_class(Auth::user()) : null,
                'module'              => $this->auditContext['module'] ?? null,
                'remarks'             => $this->auditContext['remarks'] ?? null,
            ]);
        }
    }

    /**
     * Boot the trait to hook into model lifecycle events.
     */
    public static function bootAuditableTrait(): void
    {
        static::updated(function ($model) {
            if (!$model->auditEnabled) {
                return;
            }

            $changes  = $model->getChanges();
            $original = $model->getOriginal();

            $ignored = method_exists($model, 'getAuditIgnoredColumns')
                ? $model->getAuditIgnoredColumns()
                : [];

            $map = method_exists($model, 'getAuditVariableMap')
                ? $model->getAuditVariableMap()
                : [];

            foreach ($changes as $key => $value) {
                if (in_array($key, $ignored, true)) {
                    continue;
                }

                $oldValue = $original[$key] ?? null;
                if ($oldValue == $value) {
                    continue;
                }

                $variable = $map[$key] ?? str_replace('_', ' ', $key);
                $auditModel = config('laravel-guard.audit_log_model', \Worksofallen\LaravelGuard\Models\AuditLog::class);

                if (method_exists($model, 'transformAuditValue')) {
                    $value    = $model->transformAuditValue($key, $value);
                    $oldValue = $model->transformAuditValue($key, $oldValue);
                }

                $auditModel::unguarded([
                    'morphable_id'        => $model->id,
                    'morphable_type'      => $model->getMorphClass(),
                    'variable'            => $variable,
                    'action'              => $auditModel::TYPE_ACTION_UPDATE,
                    'from'                => $oldValue,
                    'to'                  => $value,
                    'created_byable_id'   => Auth::id(),
                    'created_byable_type' => Auth::user() ? get_class(Auth::user()) : null,
                    'module'              => $model->auditContext['module'] ?? null,
                    'remarks'             => $model->auditContext['remarks'] ?? null,
                ]);
            }
        });

        static::deleted(function ($model) {
            if ($model->auditEnabled) {
                $model->logAuditDelete();
            }
        });
    }
}
