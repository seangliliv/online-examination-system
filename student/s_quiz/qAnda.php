<?php

$examId = (int) ($_GET['exam_id'] ?? 0);
header('Location: ../page/take_exam.php?exam_id=' . $examId, true, 302);
exit;
