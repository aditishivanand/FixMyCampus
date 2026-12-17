<?php
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if(preg_match('~(?:^|/)(config|database|storage|docs|tests)(?:/|$)|(?:^|/)\.~i',$path)){http_response_code(403);exit('Forbidden');}
return false;
