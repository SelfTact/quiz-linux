<?php
// limpa a sessao e volta para a inscricao
session_start();
session_unset();
session_destroy();
header("Location: index.php");
exit;
