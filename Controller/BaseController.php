<?php

abstract class BaseController
{
    /**
     * Load view file
     */
    protected function render(string $view, array $data = []): void
    {
        extract($data);

        require BASE_PATH . "/view/{$view}.php";
    }

    /**
     * Redirect helper
     */
    protected function redirect(string $url): void
    {
        header("Location: {$url}");
        exit;
    }

    /**
     * Sanitize POST input
     */
    protected function post(string $key, int $filter = FILTER_SANITIZE_SPECIAL_CHARS): ?string
    {
        $value = filter_input(INPUT_POST, $key, $filter);

        return $value !== null
            ? trim($value)
            : null;
    }
}
