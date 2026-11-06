<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Email extends Model
{
    use HasFactory;

    protected $table = 'mail_template';
    protected $primaryKey = 'template_id';

    protected $fillable = [
        'template_name',
        'content',
        'user_id'
    ];

    public static function getDataTable($params): array
    {
        $search = trim((string) ($params['search'] ?? ''));
        $start = max(0, (int) ($params['start'] ?? 0));
        $length = max(1, min(100, (int) ($params['length'] ?? 10)));
        $orderColumnIndex = is_numeric($params['orderColumnIndex'] ?? null) ? (int) $params['orderColumnIndex'] : 0;
        $orderDirection = strtolower((string) ($params['orderDirection'] ?? 'desc')) === 'asc' ? 'asc' : 'desc';

        $columns = [
            'mail_template.template_id',
            'mail_template.template_name',
            'mail_template.created_at',
            'users.full_name',
            'mail_template.template_id',
        ];
        $orderColumn = $columns[$orderColumnIndex] ?? $columns[0];

        $query = DB::table('mail_template')
            ->leftJoin('users', 'users.user_id', '=', 'mail_template.user_id')
            ->select('mail_template.*', 'users.full_name', 'users.user_name');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('mail_template.template_name', 'like', "%{$search}%")
                  ->orWhere('users.full_name', 'like', "%{$search}%")
                  ->orWhere('users.user_name', 'like', "%{$search}%")
                  ->orWhere('mail_template.content', 'like', "%{$search}%");
            });
        }

        $totalData = $query->count();

        $query->orderBy($orderColumn, $orderDirection)
              ->offset($start)
              ->limit($length);

        $data = $query->get();

        return [
            'data'  => $data,
            'total' => $totalData,
        ];
    }

    public static function getMailTemplates() 
    {
        return DB::table('mail_template')->orderBy('template_name', 'asc')->get();
    }

    public static function getCustomers() 
    {
        return DB::table('customers')
            ->select('customer_id', 'customer_name', 'email')
            ->where('status', 1)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->orderBy('customer_name', 'asc')
            ->get();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
}
