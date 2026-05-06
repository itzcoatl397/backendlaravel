<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Product;
use Symfony\Component\HttpFoundation\Response;

class QueriesController extends Controller
{

    public  function  get ()
    {

        //cnsulta
        $products = Product::all();

        return response()->json(
            [
                "products" => $products,
                "success" => true
            ],
            Response::HTTP_OK
        );

    }
    public  function  getById(int $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(
                [
                    "error" => "Product not found",
                ],Response::HTTP_NOT_FOUND
            );
        }

        return response()->json(
            $product
        );

    }

}
