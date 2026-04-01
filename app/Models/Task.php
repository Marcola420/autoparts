<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    /**
     * Os atributos que podem ser preenchidos em massa
     */
    protected $fillable = [
        'titulo',
        'descricao',
        'status',
        'prioridade',
        'due_date',
        'user_id',
    ];

    /**
     * Casts de campos para tipos específicos
     */
    protected $casts = [
        'due_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relação com o usuário dono da tarefa
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}