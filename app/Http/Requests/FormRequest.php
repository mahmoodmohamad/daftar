<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest as BaseFormRequest;
use Illuminate\Validation\Rule;

abstract class FormRequest extends BaseFormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * A category may only be attached when the signed-in user owns it.
     *
     * @return array<int, mixed>
     */
    protected function categoryRule(): array
    {
        return [
            'nullable',
            'integer',
            Rule::exists('categories', 'id')->where('user_id', $this->user()->id),
        ];
    }

    /** Empty form fields arrive as "" — store them as null. */
    protected function nullify(string ...$keys): void
    {
        $clean = [];

        foreach ($keys as $key) {
            if ($this->input($key) === '') {
                $clean[$key] = null;
            }
        }

        if ($clean !== []) {
            $this->merge($clean);
        }
    }

    /** @return array<string, string> */
    public function attributes(): array
    {
        return [
            'title' => 'العنوان',
            'name' => 'الاسم',
            'amount' => 'المبلغ',
            'category_id' => 'التصنيف',
            'notes' => 'الملاحظات',
            'body' => 'النص',
            'color' => 'اللون',
            'status' => 'الحالة',
            'currency' => 'العملة',
            'spent_at' => 'تاريخ المصروف',
            'month' => 'الشهر',
            'remind_at' => 'وقت التذكير',
            'priority' => 'الأولوية',
            'author' => 'المؤلف',
            'total_pages' => 'عدد الصفحات',
            'current_page' => 'الصفحة الحالية',
            'rating' => 'التقييم',
            'channel' => 'القناة',
            'hook' => 'الجملة الافتتاحية',
            'company' => 'الشركة',
            'role' => 'الوظيفة',
            'url' => 'الرابط',
            'source' => 'المصدر',
            'applied_at' => 'تاريخ التقديم',
            'follow_up_at' => 'تاريخ المتابعة',
            'salary_note' => 'ملاحظة الراتب',
            'target_per_week' => 'عدد المرات أسبوعياً',
            'cycle' => 'دورة التجديد',
            'next_renewal_at' => 'تاريخ التجديد',
            'remind_days_before' => 'التنبيه قبل التجديد',
            'estimated_amount' => 'المبلغ التقديري',
            'assignee' => 'المسؤول',
            'needed_by' => 'مطلوب قبل',
            'description' => 'الوصف',
        ];
    }
}
