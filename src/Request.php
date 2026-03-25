<?php

class Request
{
    private $get;
    private $post;
    private $data = [];
    private $errors = [];

    public function __construct(array $get, array $post)
    {
        $this->get = $get;
        $this->post = $post;
    }

    public function getInt($key, $default = null)
    {
        if (!isset($this->post[$key]) && !isset($this->get[$key])) {
            return $default;
        }
        $value = isset($this->post[$key]) ? $this->post[$key] : $this->get[$key];
        $filtered = filter_var($value, FILTER_VALIDATE_INT);
        return $filtered === false ? $default : $filtered;
    }

    public function validate()
    {
        $this->errors = [];
        $this->data = [];

        $n = $this->getInt('n', 10);
        $min = $this->getInt('min', 1);
        $max = $this->getInt('max', 10000);

        if ($n === null || $n < 1 || $n > 1000) {
            $this->errors[] = 'El campo "n" debe ser un entero entre 1 y 1000';
        }

        if ($min === null) {
            $this->errors[] = 'El campo "min" debe ser un entero';
        }

        if ($max === null) {
            $this->errors[] = 'El campo "max" debe ser un entero';
        }

        if ($min !== null && $max !== null && $min >= $max) {
            $this->errors[] = 'El valor "min" debe ser menor que "max"';
        }

        $this->data = [
            'n' => $n,
            'min' => $min,
            'max' => $max
        ];

        return ['errors' => $this->errors, 'data' => $this->data];
    }

    public function all()
    {
        return [
            'n' => $this->getInt('n', 10),
            'min' => $this->getInt('min', 1),
            'max' => $this->getInt('max', 10000)
        ];
    }
}
