<?php

namespace App\Support;

class TextToning
{
    /**
     * Aplica regras leves de higienização no texto gerado:
     * - Remove hashtags
     * - Limita emojis a no máximo 1
     * - Converte múltiplos pontos de exclamação/interrogação
     * - Remove espaços extras
     */
    public static function sanitize(string $text): string
    {
        $t = trim($text);

        // Remover hashtags (ex.: #SorrisosColoridos)
        $t = preg_replace('/#[\p{L}0-9_]+/u', '', $t) ?? $t;

        // Reduzir múltiplas exclamações/interrogações
        $t = preg_replace('/!{2,}/u', '!', $t) ?? $t;
        $t = preg_replace('/\?{2,}/u', '?', $t) ?? $t;

        // Colapsar múltiplos espaços
        $t = preg_replace('/\s{2,}/u', ' ', $t) ?? $t;

        // Limitar emojis a 1 (conta rústica por classe Unicode de símbolos/emojis comuns)
        $emojiPattern = '/[\x{1F300}-\x{1FAFF}\x{2600}-\x{27BF}]/u';
        if (preg_match_all($emojiPattern, $t, $matches) && count($matches[0]) > 1) {
            // Mantém o primeiro emoji e remove os demais
            $seen = 0;
            $t = preg_replace_callback($emojiPattern, function ($m) use (&$seen) {
                $seen++;
                return $seen === 1 ? $m[0] : '';
            }, $t) ?? $t;
            // Colapsar espaços novamente após remoções
            $t = preg_replace('/\s{2,}/u', ' ', $t) ?? $t;
        }

        return trim($t);
    }
}
