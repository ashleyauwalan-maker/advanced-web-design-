<?php
require 'auth_guard.php';
// Redirect to edit_student with own ID
header('Location: edit_student.php?id=' . $current_user['id']);
exit();
