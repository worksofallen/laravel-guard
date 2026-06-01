<?php

namespace Worksofallen\LaravelGuard\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $table = 'audit_logs';
    protected $primaryKey = 'id';

    protected $fillable = [
        'morphable_id',
        'morphable_type',
        'variable',
        'action',
        'from',
        'to',
        'created_byable_id',
        'created_byable_type',
        'module',
        'remarks',
    ];

    protected function serializeDate(\DateTimeInterface $date): string
    {
        return $date->format('Y-m-d H:i:s');
    }

    public const TYPE_ACTION_UPDATE = 'Update';
    public const TYPE_ACTION_CREATE = 'Create';
    public const TYPE_ACTION_DELETE = 'Delete';


    public function morphable()
    {
        return $this->morphTo();
    }

    public function createdByable()
    {
        return $this->morphTo();
    }
}
