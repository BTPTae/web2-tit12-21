
@extends('layouts.app')

@section('title', 'System | รายการสินค้า')

@section('content')

<style>
    body {
        background: #080b18;
        color: #e0eaff;
        font-family: 'Segoe UI', sans-serif;
    }

    .system-container {
        background: linear-gradient(145deg, #10182b, #080b18);
        border: 1px solid #315baf;
        box-shadow: 0 0 25px rgba(0, 110, 255, 0.15);
        padding: 30px;
        border-radius: 15px;
        margin: 30px auto;
        max-width: 1200px;
    }

    .system-title {
        color: #6cb8ff;
        text-align: center;
        font-size: 32px;
        text-shadow: 0 0 15px #007bff;
        letter-spacing: 3px;
        margin-bottom: 10px;
    }

    .system-subtitle {
        text-align: center;
        color: #829ac5;
        margin-bottom: 30px;
        letter-spacing: 2px;
    }

    .system-table {
        width: 100%;
        border-collapse: collapse;
        background: rgba(9, 17, 36, 0.9);
    }

    .system-table th {
        background: #10264b;
        color: #75caff;
        padding: 15px;
        border: 1px solid #294e86;
        text-shadow: 0 0 8px #008cff;
    }

    .system-table td {
        padding: 15px;
        border: 1px solid #233a60;
        color: #d9e8ff;
        text-align: center;
    }

    .system-table tr:hover {
        background: rgba(0, 100, 255, 0.12);
        box-shadow: inset 0 0 10px rgba(0, 140, 255, 0.1);
    }

    .system-table img {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border: 1px solid #428cff;
        border-radius: 8px;
        box-shadow: 0 0 12px rgba(0, 110, 255, 0.4);
    }

    .system-btn {
        display: inline-block;
        padding: 8px 15px;
        text-decoration: none;
        border-radius: 5px;
        margin: 3px;
        font-weight: bold;
        transition: 0.3s;
    }

    .edit-btn {
        color: #75caff;
        border: 1px solid #168cff;
        background: #10264b;
    }

    .edit-btn:hover {
        background: #168cff;
        color: white;
        box-shadow: 0 0 15px #168cff;
    }

    .delete-btn {
        color: #ff6b9d;
        border: 1px solid #ff3860;
        background: #351326;
    }

    .delete-btn:hover {
        background: #ff3860;
        color: white;
        box-shadow: 0 0 15px #ff3860;
    }

    .system-footer {
        text-align: center;
        margin-top: 25px;
        color: #426ba8;
        font-size: 13px;
        letter-spacing: 2px;
    }

    @media(max-width: 768px) {
        .system-container {
            overflow-x: auto;
        }

        .system-table {
            min-width: 750px;
        }
    }
</style>

<div class="system-container">

    <h1 class="system-title">
        SYSTEM
    </h1>

    <div class="system-subtitle">
        [ HUNTER INVENTORY MANAGEMENT ]
    </div>

    <table class="system-table">

        <tr>
            <th>รหัส</th>
            <th>ชื่อสินค้า</th>
            <th>ราคา</th>
            <th>รายละเอียด</th>
            <th>ภาพสินค้า</th>
            <th>จัดการ</th>
        </tr>

        @foreach ($products as $p)

        <tr>
            <td>{{ $p->id }}</td>

            <td>
                {{ $p->name }}
            </td>

            <td style="color:#70c5ff;">
                {{ number_format($p->price, 2) }} ฿
            </td>

            <td>
                {{ $p->desc }}
            </td>

            <td>
                <img src="{{ $p->image }}" alt="Product Image">
            </td>

            <td>
                <a href="{{ route('products.edit', $p) }}"
                   class="system-btn edit-btn">
                    ✦ แก้ไข
                </a>

                <a href="{{ route('products.delete', $p) }}"
                   class="system-btn delete-btn">
                    ✖ ลบ
                </a>
            </td>
        </tr>

        @endforeach

    </table>

    <div class="system-footer">
        SYSTEM MESSAGE : HUNTER DATA LOADED SUCCESSFULLY
    </div>

</div>

@endsection

