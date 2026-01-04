<?php

namespace App\Observers;

use App\Helpers\AuditLogHelper;
use Illuminate\Database\Eloquent\Model;

class AuditObserver
{
    public function created(Model $model)
    {
        $module = class_basename($model);
        AuditLogHelper::log('CREATE', $module, "Created new $module with ID: {$model->id}");
    }

    public function updated(Model $model)
    {
        $module = class_basename($model);
        $changes = $model->getChanges();
        unset($changes['updated_at']);
        
        $description = "Updated $module ID: {$model->id}. Changes: " . json_encode($changes);
        AuditLogHelper::log('UPDATE', $module, $description);
    }

    public function deleted(Model $model)
    {
        $module = class_basename($model);
        AuditLogHelper::log('DELETE', $module, "Deleted $module with ID: {$model->id}");
    }
}
