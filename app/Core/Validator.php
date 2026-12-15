<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Persian-language input validation.
 *
 * $v = new Validator($request->post, ['phone' => 'required|phone', ...]);
 * if ($v->fails()) { ... $v->errors() ... }
 */
final class Validator
{
    /** @var array<string,string> */
    private array $errors = [];

    /** @var array<string,mixed> */
    private array $data;

    /** @param array<string,mixed> $data */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * @param array<string,string> $rules field => 'rule|rule:param'
     */
    public function validate(array $rules): bool
    {
        $this->errors = [];
        foreach ($rules as $field => $ruleString) {
            $rulesForField = explode('|', $ruleString);
            $value = $this->data[$field] ?? null;
            if (is_string($value)) {
                $value = trim($value);
                $this->data[$field] = $value;
            }
            $isEmpty = $value === null || $value === '' || $value === [];

            foreach ($rulesForField as $rule) {
                $param = null;
                if (str_contains($rule, ':')) {
                    [$rule, $param] = explode(':', $rule, 2);
                }

                if ($rule === 'required') {
                    if ($isEmpty) {
                        $this->addError($field, $this->label($field) . ' الزامی است.');
                        break;
                    }
                    continue;
                }
                if ($isEmpty) {
                    continue; // optional fields: only 'required' applies
                }

                switch ($rule) {
                    case 'string':
                    case 'text':
                        if (!is_string($value)) {
                            $this->addError($field, $this->label($field) . ' نامعتبر است.');
                        }
                        break;
                    case 'min':
                        if (mb_strlen((string) $value) < (int) $param) {
                            $this->addError($field, $this->label($field) . ' باید دست‌کم ' . fa_num($param) . ' کاراکتر باشد.');
                        }
                        break;
                    case 'max':
                        if (mb_strlen((string) $value) > (int) $param) {
                            $this->addError($field, $this->label($field) . ' حداکثر ' . fa_num($param) . ' کاراکتر است.');
                        }
                        break;
                    case 'email':
                        if (!filter_var((string) $value, FILTER_VALIDATE_EMAIL)) {
                            $this->addError($field, 'فرمت ایمیل واردشده معتبر نیست.');
                        }
                        break;
                    case 'phone':
                        $digits = en_num((string) $value);
                        $digits = preg_replace('/[\s\-()]/', '', $digits) ?? '';
                        if (!preg_match('/^(?:\+98|0098|98|0)?9\d{9}$/', $digits)) {
                            $this->addError($field, 'شماره تماس معتبر وارد کنید (مثال: ۰۹۱۲۳۴۵۶۷۸۹).');
                        }
                        break;
                    case 'numeric':
                        if (!is_numeric($value)) {
                            $this->addError($field, $this->label($field) . ' باید عددی باشد.');
                        }
                        break;
                    case 'in':
                        $allowed = explode(',', (string) $param);
                        if (!in_array((string) $value, $allowed, true)) {
                            $this->addError($field, $this->label($field) . ' مجاز نیست.');
                        }
                        break;
                    case 'date':
                        if (strtotime((string) $value) === false) {
                            $this->addError($field, 'تاریخ واردشده معتبر نیست.');
                        }
                        break;
                    case 'slug':
                        if (!preg_match('/^[a-z0-9\-]*$/u', (string) $value)) {
                            $this->addError($field, 'نامک (slug) فقط می‌تواند شامل حروف کوچک انگلیسی، عدد و خط تیره باشد.');
                        }
                        break;
                    case 'url':
                        if (!filter_var((string) $value, FILTER_VALIDATE_URL)) {
                            $this->addError($field, 'آدرس اینترنتی معتبر نیست.');
                        }
                        break;
                    case 'accepted':
                        if ($value !== '1' && $value !== 1 && $value !== true) {
                            $this->addError($field, 'تأیید این مورد الزامی است.');
                        }
                        break;
                }
            }
        }
        return $this->errors === [];
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    /** @return array<string,string> */
    public function errors(): array
    {
        return $this->errors;
    }

    /** @return list<string> */
    public function errorList(): array
    {
        return array_values($this->errors);
    }

    private function addError(string $field, string $message): void
    {
        if (!isset($this->errors[$field])) {
            $this->errors[$field] = $message;
        }
    }

    private function label(string $field): string
    {
        $labels = [
            'name' => 'نام و نام خانوادگی',
            'full_name' => 'نام و نام خانوادگی',
            'username' => 'نام کاربری',
            'email' => 'ایمیل',
            'phone' => 'شماره تماس',
            'mobile' => 'شماره موبایل',
            'password' => 'رمز عبور',
            'password_confirm' => 'تأیید رمز عبور',
            'title' => 'عنوان',
            'slug' => 'نامک',
            'body' => 'متن',
            'description' => 'توضیحات',
            'city' => 'شهر محل سکونت',
            'subject' => 'موضوع',
            'message' => 'پیام',
            'member_type' => 'نوع عضویت',
            'interests' => 'زمینه علاقه‌مندی',
            'skills' => 'مهارت‌ها',
            'notes' => 'توضیحات تکمیلی',
            'consent' => 'رضایت‌نامه',
            'price' => 'قیمت',
            'category_id' => 'دسته‌بندی',
            'event_date' => 'تاریخ رویداد',
            'published_at' => 'تاریخ انتشار',
        ];
        return $labels[$field] ?? $field;
    }
}
