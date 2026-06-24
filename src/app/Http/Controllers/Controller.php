<?php

namespace App\Http\Controllers;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: "1.0.0",
    title: "Eszköznyilvántartó REST API",
    description: "Szerződések és eszközök nyilvántartására szolgáló backend tesztfeladat API dokumentációja."
)]
#[OA\Server(
    url: "http://localhost:8080/api",
    description: "Helyi fejlesztői API környezet"
)]
abstract class Controller
{
    //
}
