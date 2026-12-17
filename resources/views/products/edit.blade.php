
@extends('layouts.app')

@section('title', 'System | แก้ไขสินค้า')

@section('content')

<style>
    body {
        background: #080b18;
        color: #dceaff;
        font-family: 'Segoe UI', sans-serif;
    }

    .system-edit {
        max-width: 650px;
        margin: 50px auto;
        padding: 35px;
        background: linear-gradient(145deg, #101a32, #080b18);
        border: 1px solid #3479d9;
        border-radius: 15px;
        box-shadow: 0 0 30px rgba(0, 110, 255, 0.25);
    }

    .system-title {
        text-align: center;
        font-size: 32px;
        color: #72c8ff;
        text-shadow: 0 0 15px #008cff;
        letter-spacing: 3px;
        margin-bottom: 10px;
    }

    .system-subtitle {
        text-align: center;
        color: #6e91c7;
        margin-bottom: 30px;
        letter-spacing: 2px;
    }

    .system-label {
        display: block;
        color: #7ccaff;
        margin-bottom: 8px;
        margin-top: 20px;
    }

    .system-input {
        width: 100%;
        padding: 13px;
        box-sizing: border-box;
        background: #0b1429;
        border: 1px solid #294e86;
        border-radius: 6px;
        color: #ffffff;
        outline: none;
        transition: 0.3s;
    }

    .system-input:focus {
        border-color: #00aaff;
        box-shadow: 0 0 15px rgba(0, 140, 255, 0.4);
    }

    .system-btn {
        width: 100%;
        margin-top: 30px;
        padding: 14px;
        background: linear-gradient(90deg, #103c80, #007bff);
        border: 1px solid #62baff;
        border-radius: 6px;
        color: white;
        font-size: 17px;
        font-weight: bold;
        cursor: pointer;
        letter-spacing: 2px;
        transition: 0.3s;
    }

    .system-btn:hover {
        background: #168cff;
        box-shadow: 0 0 20px #168cff;
        transform: translateY(-2px);
    }

    .system-back {
        display: block;
        text-align: center;
        margin-top: 20px;
        color: #72c8ff;
        text-decoration: none;
    }

    .system-back:hover {
        color: white;
        text-shadow: 0 0 10px #008cff;
    }

    .system-footer {
        text-align: center;
        color: #426ba8;
        font-size: 12px;
        margin-top: 25px;
        letter-spacing: 2px;
    }
</style>

<div class="system-edit">

    <h1 class="system-title">
        SYSTEM
    </h1>

    <div class="system-subtitle">
        [ ITEM INFORMATION UPDATE ]
    </div>

    <form action="{{ route('products.update', $products) }}" method="post">

        @csrf
        @method('PUT')

        <label class="system-label">✦ ชื่อสินค้า</label>
        <input class="system-input" type="text"
               name="name" value="{{ $products->name }}" required>

        <label class="system-label">✦ ราคา</label>
        <input class="system-input" type="number"
               name="price" value="{{ $products->price }}"
               step="0.01" min="0" required>

        <label class="system-label">✦ รายละเอียดสินค้า</label>
        <input class="system-input" type="text"
               name="desc" value="{{ $products->desc }}" required>

        <label class="system-label">✦ ลิงค์ภาพสินค้า</label>
        <input class="system-input" type="text"
               name="image" value="{{ $products->image }}">

        <button class="system-btn" type="submit">
            ⚡ UPDATE ITEM
        </button>

    </form>

    <a href="{{ route('products.index') }}" class="system-back">
        ← กลับสู่รายการสินค้า
    </a>

    <div class="system-footer">
        SYSTEM MESSAGE : MODIFY ITEM DATA
    </div>

</div>

@endsection

