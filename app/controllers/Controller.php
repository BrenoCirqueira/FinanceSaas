<?php

class Controller
{
    /**
     * Renderiza uma view dentro do layout principal.
     *
     * @param string $view Caminho relativo dentro de views (ex: 'auth/login')
     * @param array $data Dados a serem extraídos para a view
     */
    protected function render(string $view, array $data = []): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            http_response_code(500);
            echo 'View não encontrada.';
            return;
        }

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/layouts/navbar.php';
        require $viewFile;
        require __DIR__ . '/../views/layouts/footer.php';
    }

    /**
     * Redireciona para outra rota.
     */
    protected function redirect(string $controller, string $action = 'index', array $params = []): void
    {
        $query = http_build_query(array_merge(
            ['controller' => $controller, 'action' => $action],
            $params
        ));

        header('Location: /index.php?' . $query);
        exit;
    }
}

?>

