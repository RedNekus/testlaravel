<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;

class MenuController extends Controller
{
    public function getMenuItems()
    {
        // 1 SQL query: получаем все пункты меню
        $items = MenuItem::all();

        // Преобразуем в ассоциативный массив по id для быстрого доступа
        $itemMap = [];
        foreach ($items as $item) {
            $item->children = []; // инициализируем children у каждого элемента
            $itemMap[$item->id] = $item;
        }

        $tree = [];

        // Распределяем элементы: корневые — в $tree, остальные — в children родителя
        foreach ($itemMap as $item) {
            if ($item->parent_id === null) {
                $tree[] = $item;
            } else {
                if (isset($itemMap[$item->parent_id])) {
                    $itemMap[$item->parent_id]->children[] = $item;
                }
            }
        }

        return response()->json($tree);
    }
}