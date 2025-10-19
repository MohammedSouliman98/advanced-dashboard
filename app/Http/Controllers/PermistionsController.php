<?php

namespace App\Http\Controllers;

use App\Models\permistions;
use Illuminate\Http\Request;

class PermistionsController extends Controller
{
    public function index (){

       $permistions =   permistions::all();
       
       return response()->json([
        'data' => $permistions
       ]);
    }

    public function show($id) {

        $permistionsuesr =  permistions::select('المشتريات','العملاء','الموردين','انشاء فاتوره مبيعات' ,'الاشعارات' ,'ملاحظات زيل الفاتوره' ,'قارئ الاسعار' ,'اصدار التطبيق' ,'ايقونات سوشيال ميديا' ,'البيانات و النسخ الاحتبياطي', 'نسخ الاحتبياطي في جهازك' )->where('user_id' , $id)->get();

        return response()->json([
            'data' => $permistionsuesr
           ]);
    }
}
