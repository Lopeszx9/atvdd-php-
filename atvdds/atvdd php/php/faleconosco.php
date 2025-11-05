<?php include("topo.php"); ?>
<?php include("menu.php"); ?>

<main>
    <h2>Fale Conosco</h2>
    <form action="faleconosco.php" method="post">
        <label>Nome:</label><br>
        <input type="text" name="nome" required><br>

        <label>E-mail:</label><br>
        <input type="email" name="email" required><br>

        <label>Mensagem:</label><br>
        <textarea name="mensagem" rows="5" required></textarea><br>

        <input type="submit" value="Enviar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = htmlspecialchars($_POST['nome']);
        $email = htmlspecialchars($_POST['email']);
        $mensagem = htmlspecialchars($_POST['mensagem']);
        echo "<p>Obrigado, $nome! Sua mensagem foi enviada com sucesso.</p>";
    }
    ?>
</main>

<?php include("rodape.php"); ?>