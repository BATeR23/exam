<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'status' => 'true',
            'task_id' => $this->id, // Исправлено: было 'task-id'
            'title' => $this->title,
            'comp_date' => $this->comp_date,
            'author' => $this->author,
            'created' => date('d.m.Y', strtotime($this->created_at)),
            'updated' => date('d.m.Y', strtotime($this->updated_at))
        ];
    }
}
