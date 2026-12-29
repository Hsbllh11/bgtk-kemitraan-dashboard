<?php

if (! function_exists('t')) {
    /** Teks sumber bahasa Indonesia; bila locale = en dicari di lang/en.json. */
    function t(string $teks, array $replace = []): string
    {
        $hasil = app()->getLocale() === 'en' ? __($teks) : $teks;

        foreach ($replace as $kunci => $nilai) {
            $hasil = str_replace(':' . $kunci, (string) $nilai, $hasil);
        }

        return $hasil;
    }
}