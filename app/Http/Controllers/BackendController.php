<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;


class BackendController extends Controller
{
    //

    private $names = [
        1 => [
            'name' => 'Gerardo',
            'age' => 25,
            'city' => 'Mexico City'
        ],
        2 => [
            'name' => 'Maria',
            'age' => 30,
            'city' => 'Madrid'
        ],
        3 => [
            'name' => 'John',
            'age' => 28,
            'city' => 'New York'
        ],
    ];

    public function getAll()
    {
        return response()->json(
            [

                'data' => $this->names,
                'status' => true,
                "timestamp" => now()
            ]
        );
    }

    public function get($id)
    {
        if (isset($this->names[$id])) {
            return response()->json(
                [
                    'data' => $this->names[$id],
                    'status' => true,
                    "timestamp" => now()
                ],
                Response::HTTP_OK
            );
        }

        return response()->json(
            [
                "error" => "Not found",
                "status" => false,
            ],
            Response::HTTP_NOT_FOUND
        );
    }

//METHIOD POST
    public function create(Request $request)
    {

        $person = [
            "id" => count($this->names) + 1,
            "name" => $request->input("name"),
            "age" => $request->input("age"),
            "city" => $request->input("city")
        ];

        $this->names[$person["id"]] = $person;

        return response()->json(
            [

                "message" => "Person created successfully",
                "data" => $person,
                "status" => true,
            ],
            Response::HTTP_CREATED
        );


    }

    public function update(Request $request, $id)
    {
        if (isset($this->names[$id])) {
            $this->names[$id]["name"] = $request->input("name", $this->names[$id]["name"]);
            $this->names[$id]["age"] = $request->input("age", $this->names[$id]["age"]);
            $this->names[$id]["city"] = $request->input("city", $this->names[$id]["city"]);
            return response()->json(
                [
                    "message" => "Person updated successfully",
                    "data" => $this->names[$id],
                ]
            );
        }
        return response()->json(
            [
                "error" => "error",
                "status" => false,
            ],
            Response::HTTP_NOT_FOUND
        );

    }

    public function delete($id)
    {
        if (isset($this->names[$id])) {

            unset($this->names[$id]);
            return response()->json(
                [
                    "message" => "Person deleted successfully",
                ],
                Response::HTTP_OK
            );


        }
        return response()->json(
            [
                "error" => "La persona no existe",
                "status" => false,
            ],
            Response::HTTP_NOT_FOUND
        );
    }
}
