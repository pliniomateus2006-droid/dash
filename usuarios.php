<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuários</title>

    <!-- CSS -->
    <link rel="stylesheet" href="dash.css">

    <!-- Ícones -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>

    <main>
        <div class="header-content">
            <h2>Gestão de Usuários</h2>
            <p>Visualize e gerencie as permissões dos usuários do sistema.</p>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Acesso</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>   
                </thead>

                <tbody>
                    <tr>
                        <td>01</td>
                        <td>Pablo mateus</td>
                        <td>122539@unifev.edu.br</td>
                        <td>Administrador</td>
                        <td><span class="badge ativo">Ativo</span></td>  
                        <td>
                            <button class="btn-icon">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td>02</td>
                        <td>lucas matilho</td>
                        <td>lucasmatilho@email.com</td>
                        <td>Editor</td>
                        <td><span class="badge ativo">ativo</span></td>
                        <td>
                            <button class="btn-icon">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                        </td>
                    </tr>
                    <tr>
                        <td>03</td>
                        <td>Plinio mateus</td>
                        <td>plinionogueira@email.com</td>
                        <td>Editor</td>
                        <td><span class="badge inativo">inativo</span></td>
                        <td>
                            <button class="btn-icon">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- BOTÃO CENTRALIZADO -->
        <div class="cad-container">
            <a href="cad-usuarios.php" class="btn">
                <i class="fa-solid fa-arrow-left"></i> Cadastrar
            </a>
        </div>

    </main>

</body>
</html>