<?php
function cleanInput($value){
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

function redirect($url){
    header("Location: $url");
    exit;
}

function showMessageHTML($msg){
    if(!empty($msg)){
        echo "<div style='
            background:#ff4d4d;
            color:#fff;
            padding:10px;
            margin-bottom:15px;
            border-radius:8px;
            font-size:14px;
        '>$msg</div>";
    }
}

