<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Config extends Model
{
    use HasFactory;

    protected $table = 'configs';
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['code', 'key', 'value', 'serialized'];
    public $timestamps = true;

    public static function getConfig($key)
    {
        $config = self::where('key', $key)->first();

        if (!$config) {
            return null;
        }

        return $config->serialized ? json_decode($config->value, true) : $config->value;
    }

    public static function saveConfig($code, $data = array())
    {
        foreach ($data as $key => $value) {
            $val = is_array($value) ? json_encode($value) : ($value ?? '');
            self::updateOrCreate(
                ['key' => $key],
                [
                    'code'       => $code,
                    'value'      => $val,
                    'serialized' => is_array($value) ? 1 : 0
                ]
            );
        }

        return true;
    }

    public static function getSections() 
    {
        return DB::table('sections')->orderBy('sort_order', 'asc')->get();
    }

    public static function getSection($section_id = 0) 
    {
        return DB::table('sections')->where('section_id', $section_id)->first();
    }

    public static function addSection($data = array()) 
    {
        $userId = auth()->id() ?? (session()->has('user.user_id') ? session('user.user_id') : 1);

        DB::table('sections')->insert([
            'section_name' => $data['design_section_title'],
            'section_type' => $data['design_section_type'] ?? 'html',
            'content'      => $data['design_section_content'] ?? '',
            'user_id'      => $userId,
            'date_added'   => date('Y-m-d H:i:s')
        ]);
    }

    public static function editSection($data = array()) 
    {
        $userId = auth()->id() ?? (session()->has('user.user_id') ? session('user.user_id') : 1);

        DB::table('sections')->where('section_id', $data['section_id'])->update([
            'section_name' => $data['design_section_title'],
            'section_type' => $data['design_section_type'] ?? 'html',
            'content'      => $data['design_section_content'] ?? '',
            'user_id'      => $userId
        ]);
    }

    public static function deleteSection($section_id = 0)
    {
        DB::table('sections')->where('section_id', $section_id)->delete();
    }

    public static function orderSection($data)
    {
        $lists = json_decode($data, true);

        foreach ($lists as $list) {
            DB::table('sections')->where('section_id', $list['id'])->update([
                'sort_order' => $list['index']
            ]);
        }
    }
}
