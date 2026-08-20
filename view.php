<?php

class Views{

    static function renderVeiw(string $files,array $data=[]){
      
       if (file_exists($files)) {
        require_once dirname(__DIR__)."/Views/$files.html.php";
       }

    }
}


class Views1{

static function renderView(string $file,array $data = []){
    $viewData = $data;
    require_once("/scr/view/$file.html.php");
}
}