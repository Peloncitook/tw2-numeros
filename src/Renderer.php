<?php

class Renderer
{
    public function renderForm($data = [])
    {
        ob_start();
        include __DIR__ . '/../views/form.php';
        return ob_get_clean();
    }

    public function renderResults($numbers, $stats, $previousInput = [])
    {
        ob_start();
        include __DIR__ . '/../views/results.php';
        return ob_get_clean();
    }

    private function escape($value)
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}
