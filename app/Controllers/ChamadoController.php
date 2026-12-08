<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Models\Chamado;

class ChamadoController extends BaseController
{
    private Chamado $chamadoModel;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->chamadoModel = new Chamado();
    }

    private function validarDadosChamado(string $titulo, string $descricao, string $prioridade): array
    {
        $erros = [];

        if ($titulo === '' || mb_strlen($titulo) < 3) {
            $erros[] = 'O título deve ter pelo menos 3 caracteres.';
        }

        if ($descricao === '' || mb_strlen($descricao) < 5) {
            $erros[] = 'A descrição deve ter pelo menos 5 caracteres.';
        }

        $prioridadesPermitidas = ['Baixa', 'Media', 'Alta'];
        if (!in_array($prioridade, $prioridadesPermitidas, true)) {
            $erros[] = 'Prioridade informada é inválida.';
        }

        return $erros;
    }

    public function index(): void
    {
        $filtroStatus = $_GET['status'] ?? null;
        $chamados = $filtroStatus
            ? $this->chamadoModel->listarPorStatus((string) $filtroStatus)
            : $this->chamadoModel->listarTodos();

        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        $erros = $_SESSION['flash_erros'] ?? [];
        unset($_SESSION['flash_mensagem'], $_SESSION['flash_erros']);

        $this->render('chamados/listar', [
            'tituloPagina' => 'Listagem de Chamados',
            'chamados' => $chamados,
            'filtroAtivo' => $filtroStatus ?: 'Todos',
            'mensagem' => $mensagem,
            'erros' => $erros,
        ]);
    }

    public function criar(): void
    {
        $mensagem = $_SESSION['flash_mensagem'] ?? null;
        $erros = $_SESSION['flash_erros'] ?? [];
        unset($_SESSION['flash_mensagem'], $_SESSION['flash_erros']);

        $this->render('chamados/criar', [
            'tituloPagina' => 'Novo Chamado',
            'mensagem' => $mensagem,
            'erros' => $erros,
        ]);
    }

    public function salvar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }

        $this->validarCsrf();

        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $this->redirecionar('?url=chamado/criar');
        }

        $this->chamadoModel->criar($titulo, $descricao, $prioridade);
        $_SESSION['flash_mensagem'] = 'Chamado criado com sucesso!';
        $this->redirecionar('?url=chamado/index');
    }

    public function editar(string $id = '0'): void
    {
        $idInt = (int) $id;
        $chamado = $this->chamadoModel->buscarPorId($idInt);

        if (!$chamado) {
            $_SESSION['flash_mensagem'] = 'Chamado técnico não encontrado.';
            $this->redirecionar('?url=chamado/index');
        }

        $erros = $_SESSION['flash_erros'] ?? [];
        unset($_SESSION['flash_erros']);

        $this->render('chamados/editar', [
            'tituloPagina' => "Editar Chamado #{$idInt}",
            'chamado' => $chamado,
            'erros' => $erros,
        ]);
    }

    public function atualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }

        $this->validarCsrf();

        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $titulo = trim((string) ($_POST['titulo'] ?? ''));
        $descricao = trim((string) ($_POST['descricao'] ?? ''));
        $prioridade = trim((string) ($_POST['prioridade'] ?? 'Media'));
        $status = trim((string) ($_POST['status'] ?? 'Aberto'));

        if (!$id || $id <= 0) {
            $_SESSION['flash_mensagem'] = 'ID inválido para atualização.';
            $this->redirecionar('?url=chamado/index');
        }

        $chamadoAtual = $this->chamadoModel->buscarPorId((int) $id);
        if ($chamadoAtual && $chamadoAtual['status'] === 'Concluido' && $chamadoAtual['prioridade'] !== $prioridade) {
            $_SESSION['flash_erros'] = ['Não é permitido alterar a prioridade de um chamado já concluído.'];
            $this->redirecionar("?url=chamado/editar/{$id}");
        }

        $erros = $this->validarDadosChamado($titulo, $descricao, $prioridade);
        $statusPermitidos = ['Aberto', 'Em Andamento', 'Concluido'];
        if (!in_array($status, $statusPermitidos, true)) {
            $erros[] = 'Status informado é inválido.';
        }

        if (!empty($erros)) {
            $_SESSION['flash_erros'] = $erros;
            $this->redirecionar("?url=chamado/editar/{$id}");
        }

        $this->chamadoModel->atualizar((int) $id, $titulo, $descricao, $prioridade, $status);
        $_SESSION['flash_mensagem'] = "Chamado #{$id} atualizado com sucesso!";
        $this->redirecionar('?url=chamado/index');
    }

    public function excluir(string $id = '0'): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit('Método HTTP não permitido.');
        }

        $this->validarCsrf();

        $idRecebido = $_POST['id'] ?? $id;
        $idInt = (int) $idRecebido;

        $chamadoAtual = $this->chamadoModel->buscarPorId($idInt);
        if (!$chamadoAtual) {
            $_SESSION['flash_mensagem'] = 'Chamado não encontrado.';
            $this->redirecionar('?url=chamado/index');
        }

        if ($chamadoAtual['status'] === 'Concluido') {
            $_SESSION['flash_mensagem'] = 'Operação bloqueada: Chamados concluídos não podem ser excluídos.';
            $this->redirecionar('?url=chamado/index');
        }

        $this->chamadoModel->excluir($idInt);
        $_SESSION['flash_mensagem'] = "Chamado #{$idInt} excluído com sucesso!";
        $this->redirecionar('?url=chamado/index');
    }

    public function apiListar(): void
    {
        $chamados = $this->chamadoModel->listarTodos();
        $this->jsonResponse([
            'sucesso' => true,
            'total' => count($chamados),
            'dados' => $chamados,
        ], 200);
    }
}