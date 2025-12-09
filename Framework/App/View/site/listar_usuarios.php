<div class="card m-4 p-4">
    <table>
        <thead class="table-primary">
            <tr>
            <td>ID</td>
            <td>Nome</td>
            <td>CPF</td>
            <td>Email</td>
            <td>Senha</td>
            <td>Telefone</td>
            <td>Moderacao</td>
            <td>Data De Criação</td>
            <td>Ações</td>
            </tr>
        </thead>
        <tbody>
            <?php foreach($this->getView()->listar_usuarios as $user) {?>
            <tr>
                <td><?php echo $user->__get('userId'); ?></td> 
                <td><?php echo $user->__get('userName'); ?></td> 
                <td><?php echo $user->__get('cpf'); ?></td> 
                <td><?php echo $user->__get('email'); ?></td> 
                <td><?php echo $user->__get('senha'); ?></td> 
                <td><?php echo $user->__get('telefone'); ?></td> 
                <td><?php echo $user->__get('moderacaoId'); ?></td> 
                <td><?php echo $user->__get('dataCriacao'); ?></td> 
                <td><a href="editar_usuario?id=<?php echo $user->__get('userId') ;?>">Editar</a> / <a href="usuario/excluir?id=<?php echo $user->__get('userId') ;?>">Excluir</a></td> 
            </tr>
            <?php } ?>
        </tbody>
        
    </table>
</div>