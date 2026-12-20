<?php

return [
    'prohibited' => 'الطلب مرفوض.',
    'required' => 'حقل :attribute مطلوب.',
    'string' => 'حقل :attribute لازم يكون نصًا.',
    'email' => 'صيغة :attribute غير صحيحة.',
    'unique' => ':attribute مستخدم قبل كده.',
    'confirmed' => 'تأكيد :attribute مش مطابق.',
    'numeric' => 'حقل :attribute لازم يكون رقمًا.',
    'integer' => 'حقل :attribute لازم يكون رقمًا صحيحًا.',
    'exists' => 'القيمة المختارة في :attribute غير صحيحة.',
    'in' => 'القيمة المختارة في :attribute غير صحيحة.',
    'date' => 'حقل :attribute لازم يكون تاريخًا صحيحًا.',
    'after_or_equal' => 'لازم يكون :attribute النهارده أو بعده.',
    'gte' => ['numeric' => 'لازم تكون قيمة :attribute أكبر من أو تساوي :value.'],
    'min' => [
        'numeric' => 'لازم تكون قيمة :attribute :min على الأقل.',
        'string' => 'لازم يكون :attribute :min حروف على الأقل.',
    ],
    'max' => [
        'numeric' => 'لازم متزيدش قيمة :attribute عن :max.',
        'string' => 'لازم متزيدش حروف :attribute عن :max.',
    ],

    'attributes' => [
        'name' => 'الاسم',
        'email' => 'الإيميل',
        'password' => 'كلمة المرور',
        'role' => 'نوع الحساب',
        'category_id' => 'التصنيف',
        'title' => 'العنوان',
        'description' => 'الوصف',
        'budget_min' => 'أقل ميزانية',
        'budget_max' => 'أعلى ميزانية',
        'deadline' => 'موعد التسليم',
        'cover_letter' => 'نص العرض',
        'price' => 'السعر',
        'delivery_days' => 'مدة التنفيذ',
        'rejection_reason' => 'سبب الرفض',
        'subject' => 'الموضوع',
        'message' => 'الرسالة',
    ],
];