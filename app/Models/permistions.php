<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class permistions extends Model
{
    use HasFactory;

    protected $table = 'permistions';

    protected $fillable = [
        'user_id',
        'المشتريات',
        'العملاء',
        'الموردين',
        'انشاء فاتوره مبيعات',
        'الاشعارات',
        'ملاحظات زيل الفاتوره',
        'قارئ الاسعار',
        'اصدار التطبيق',
        'ايقونات سوشيال ميديا',
        'البيانات و النسخ الاحتبياطي',
        'نسخ الاحتبياطي في جهازك'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
