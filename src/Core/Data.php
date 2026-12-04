<?php

declare(strict_types=1);

namespace App\Core;

class Data
{
    public function prepareInput(array $array): array
    {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $array[$key] = $this->prepareInput($value);

                continue;
            }

            if (is_string($value)) {
                $array[$key] = mb_trim($value, null, DEFAULT_CHARSET);
            }
        }

        return $array;
    }

    public function prepareOutput(array $array): array
    {
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                $array[$key] = $this->prepareOutput($value);

                continue;
            }

            if (is_string($value) && !$this->isRawOutputKey($key)) {
                $array[$key] = htmlspecialchars(
                    $value,
                    ENT_QUOTES | ENT_SUBSTITUTE,
                    DEFAULT_CHARSET
                );
            }
        }

        return $array;
    }

    private function isRawOutputKey(string $key): bool
    {
        return preg_match('/^error([_0-9]*)$/', $key) === 1
            || preg_match('/^page_navigator([_0-9]*)$/', $key) === 1;
    }

    public static function prepareUtf8Text(string $text): string
    {
        return strtr(
            $text,
            [
                'ą' => 'a',
                'ć' => 'c',
                'ę' => 'e',
                'ł' => 'l',
                'ń' => 'n',
                'ó' => 'o',
                'ś' => 's',
                'ź' => 'z',
                'ż' => 'z',
                'Ą' => 'A',
                'Ć' => 'C',
                'Ę' => 'E',
                'Ł' => 'L',
                'Ń' => 'N',
                'Ó' => 'O',
                'Ś' => 'S',
                'Ź' => 'Z',
                'Ż' => 'Z'
            ]
        );
    }

    public static function prepareUrlText(string $text): string
    {
        $text = self::prepareUtf8Text($text);
        $text = mb_strtolower($text, DEFAULT_CHARSET);

        $text = strtr(
            $text,
            [
                ' ' => '-',
                '_' => '-',
                '&nbsp;' => '-',
                '&lt;' => '-',
                '&gt;' => '-',
                '&laquo;' => '-',
                '&raquo;' => '-',
                '&copy;' => 'c',
                '&reg;' => 'r',
                '&amp;' => '-',
                '&quot;' => '',
                '&lsquo;' => '',
                '&rsquo;' => '',
                '&ldquo;' => '',
                '&rdquo;' => '',
                '&#034;' => '',
                '&#038;' => '-',
                '&#039;' => '',
                '&#34;' => '',
                '&#38;' => '-',
                '&#39;' => '',
                '&#8208;' => '-',
                '&#8209;' => '-',
                '&#8210;' => '-',
                '&#8211;' => '-',
                '&#8216;' => '',
                '&#8217;' => '',
                '&#8218;' => '',
                '&#8219;' => '',
                '&#8220;' => '',
                '&#8221;' => '',
                '&#8222;' => '',
                '&#8223;' => '',
                '&#8228;' => '',
                '&#8229;' => '',
                '&#8230;' => '',
                '&' => '-',
                '#' => '',
                ';' => '',
                ',' => '',
                '.' => '-',
                ':' => '',
                '!' => '',
                '?' => '',
                "\\" => '-',
                '|' => '-',
                '(' => '',
                ')' => '',
                '[' => '',
                ']' => '',
                '{' => '',
                '}' => '',
                '<' => '-',
                '>' => '-',
                '=' => '-',
                '+' => '-',
                '/' => '-',
                '*' => '-',
                '^' => '-',
                '%' => '',
                '$' => '',
                '@' => '-',
                '~' => '',
                '`' => '',
                "'" => '',
                '"' => ''
            ]
        );

        $text = preg_replace('/-+/', '-', $text);

        return mb_trim($text, '-', DEFAULT_CHARSET);
    }

    public static function prepareHtmlText(string $text): string
    {
        return str_replace(["\r\n", "\n", "\r"], '<br>', $text);
    }

    public static function prepareDescText(
        string $text,
        int $length = 155
    ): string {
        $text = str_replace(["\r\n", "\n", "\r"], ' ', $text);

        if (mb_strlen($text, DEFAULT_CHARSET) > $length) {
            $text = mb_substr($text, 0, $length, DEFAULT_CHARSET);

            $text = mb_substr(
                $text,
                0,
                mb_strrpos($text, ' ', 0, DEFAULT_CHARSET),
                DEFAULT_CHARSET
            );

            $text .= '...';
        }

        return $text;
    }
}
