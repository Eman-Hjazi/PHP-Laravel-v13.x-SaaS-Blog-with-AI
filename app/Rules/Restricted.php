<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class Restricted implements ValidationRule
{

    public function __construct(protected array $words = []) {}
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {

        $wordsInInput = explode(' ', $value);


        foreach ($wordsInInput as $word) {


            $cleanWord = trim($word, " \t\n\r\0\x0B.,-_()");

            if (in_array(strtolower($cleanWord), $this->words)) {
                $fail("The {$attribute} contains a forbidden word: {$cleanWord}.");
                return;
            }
        }
    }
}
