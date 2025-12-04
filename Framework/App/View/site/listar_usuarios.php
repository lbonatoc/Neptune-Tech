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
            <td>Ações</td>
            </tr>
        </thead>
        <tbody>
            <?php foreach($this->getView()->listar_usuarios as $user) {?>
            <tr>
                <td><?php echo $user->__get('USERID'); ?></td> 
                <td><?php echo $user->__get('USERNAME'); ?></td> 
                <td><?php echo $user->__get('USERCPF'); ?></td> 
                <td><?php echo $user->__get('USERMAIL'); ?></td> 
                <td><?php echo $user->__get('USERPASSWORD'); ?></td> 
                <td><?php echo $user->__get('USERTEL'); ?></td> 
                <td><a href="editar_usuario?id=<?php echo $user->__get('USERID') ;?>">Editar</a> / <a href="usuario/excluir?id=<?php echo $user->__get('USERID') ;?>">Excluir</a></td> 
            </tr>
            <?php } ?>
        </tbody>
        
    </table>
</div>