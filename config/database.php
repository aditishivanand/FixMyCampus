<?php
return ['host'=>getenv('FMC_DB_HOST') ?: '127.0.0.1','port'=>getenv('FMC_DB_PORT') ?: '3306','name'=>getenv('FMC_DB_NAME') ?: 'fixmycampus','user'=>getenv('FMC_DB_USER') ?: 'root','password'=>getenv('FMC_DB_PASSWORD') ?: ''];
