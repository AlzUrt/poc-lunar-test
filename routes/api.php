<?php

use App\Rest\Controllers\AttributeValuesController;
use App\Rest\Controllers\ProductsController;
use Lomkit\Rest\Facades\Rest;

Rest::resource('products', ProductsController::class);
Rest::resource('attribute-values', AttributeValuesController::class);
