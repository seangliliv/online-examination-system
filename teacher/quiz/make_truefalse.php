<?php

$examId = (int) ($_GET['exam_id'] ?? $_SESSION['exam_id'] ?? 0);
header('Location: ../page/questions.php?exam_id=' . $examId, true, 302);
exit;
