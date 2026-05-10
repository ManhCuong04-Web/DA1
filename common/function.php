<?php

// Hàm view dùng để render view

function view($path_view, $data = [])
{
    extract($data);

    $path_view = str_replace(".", "/", $path_view);

    include_once ROOT_DIR . "views/$path_view.php";
}

//Hàm dd dùng để debug
function dd($data)
{
    echo "<pre>";
    var_dump($data);
    echo "</pre>";
}

        function session_flash($key)
    {
        if (isset($_SESSION[$key])) {
            $msg = $_SESSION[$key];
            unset($_SESSION[$key]);
            return $msg;
        }
        return null;
    }
    function translate_status($status)
{
    // Mảng ánh xạ trạng thái số sang chuỗi mô tả
    $status_map = [
        0 => "Chờ xử lý",
        1 => "Đã xử lý",
        2 => "Đang vận chuyển",
        3 => "Đã giao hàng",
        4 => "Đã hủy",
    ];
    

    // Nếu trạng thái tồn tại trong mảng thì trả về mô tả, ngược lại trả về "Không xác định"
    return isset($status_map[$status]) ? $status_map[$status] : "Không xác định";
}
