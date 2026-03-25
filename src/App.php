<?php

class App
{
    private $request;
    private $renderer;

    public function __construct(Request $request, Renderer $renderer)
    {
        $this->request = $request;
        $this->renderer = $renderer;
    }

    public function run()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handlePost();
        } else {
            $this->handleGet();
        }
    }

    private function handlePost()
    {
        $validation = $this->request->validate();
        $errors = $validation['errors'];
        $data = $validation['data'];

        if (empty($errors)) {
            $generator = new RandomGenerator($data['n'], $data['min'], $data['max']);
            $numbers = $generator->generate();

            $_SESSION['result'] = [
                'numbers' => $numbers,
                'stats' => [
                    'sum' => $generator->getSum(),
                    'average' => $generator->getAverage(),
                    'min' => $generator->getMin(),
                    'max' => $generator->getMax()
                ]
            ];
            $_SESSION['input'] = $data;
            unset($_SESSION['errors']);
        } else {
            $_SESSION['errors'] = $errors;
            $_SESSION['input'] = $data;
            unset($_SESSION['result']);
        }

        header('Location: index.php');
        exit;
    }

    private function handleGet()
    {
        $errors = [];
        $input = ['n' => 10, 'min' => 1, 'max' => 10000];
        $result = null;

        if (isset($_SESSION['errors'])) {
            $errors = $_SESSION['errors'];
            unset($_SESSION['errors']);
        }

        if (isset($_SESSION['input'])) {
            $input = $_SESSION['input'];
            unset($_SESSION['input']);
        }

        if (isset($_SESSION['result'])) {
            $result = $_SESSION['result'];
            unset($_SESSION['result']);
        }

        echo $this->renderPage($errors, $input, $result);
    }

    private function renderPage($errors, $input, $result)
    {
        $html = '<!DOCTYPE html>';
        $html .= '<html lang="es">';
        $html .= '<head>';
        $html .= '<meta charset="UTF-8">';
        $html .= '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
        $html .= '<title>Generador de Números Aleatorios</title>';
        $html .= '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">';
        $html .= '</head>';
        $html .= '<body class="bg-light">';
        $html .= '<div class="container py-5">';
        $html .= '<h1 class="text-center mb-4">Generador de Números Aleatorios</h1>';

        if (!empty($errors)) {
            $html .= '<div class="alert alert-danger"><ul class="mb-0">';
            foreach ($errors as $error) {
                $html .= '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
            }
            $html .= '</ul></div>';
        }

        $html .= $this->renderer->renderForm($input);

        if ($result !== null) {
            $html .= $this->renderer->renderResults($result['numbers'], $result['stats'], $input);
        }

        $html .= '</div>';
        $html .= '</body>';
        $html .= '</html>';

        return $html;
    }
}
