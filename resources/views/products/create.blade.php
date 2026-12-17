
@extends('layouts.app')

@section('title', 'SYSTEM | เพิ่มสินค้าใหม่')

@section('content')

<style>
    .system-product {
        min-height: 85vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 50px 20px;
        position: relative;
        overflow: hidden;
        background:
            radial-gradient(circle at center, #111c3d 0%, #050711 65%, #020308 100%);
        color: #e0f7ff;
        font-family: 'Segoe UI', sans-serif;
    }

    .system-product::before {
        content: "";
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(0, 195, 255, 0.06) 1px, transparent 1px),
            linear-gradient(90deg, rgba(0, 195, 255, 0.06) 1px, transparent 1px);
        background-size: 40px 40px;
        animation: gridMove 15s linear infinite;
    }

    .product-circle {
        position: absolute;
        width: 550px;
        height: 550px;
        border: 2px solid rgba(0, 195, 255, 0.15);
        border-radius: 50%;
        box-shadow:
            0 0 30px #003bff33,
            inset 0 0 30px #003bff22;
        animation: rotateCircle 25s linear infinite;
    }

    .product-circle::before,
    .product-circle::after {
        content: "";
        position: absolute;
        inset: 35px;
        border: 1px dashed rgba(150, 0, 255, 0.35);
        border-radius: 50%;
    }

    .product-circle::after {
        inset: 80px;
        border-color: rgba(0, 225, 255, 0.25);
        animation: rotateCircle 15s linear infinite reverse;
    }

    .product-panel {
        width: 100%;
        max-width: 650px;
        position: relative;
        z-index: 2;
        padding: 40px;
        background: rgba(5, 10, 25, 0.92);
        border: 1px solid #00d9ff66;
        border-radius: 18px;
        box-shadow:
            0 0 25px #005dff33,
            0 0 60px #6b00ff22,
            inset 0 0 30px #001d4422;
        backdrop-filter: blur(12px);
        animation: panelGlow 4s ease-in-out infinite alternate;
    }

    .system-title {
        text-align: center;
        font-size: 32px;
        font-weight: 900;
        letter-spacing: 5px;
        color: #00eaff;
        text-shadow: 0 0 15px #00bfff, 0 0 35px #6200ff;
        margin-bottom: 8px;
    }

    .system-subtitle {
        text-align: center;
        color: #9caed4;
        letter-spacing: 3px;
        font-size: 12px;
        margin-bottom: 30px;
    }

    .system-line {
        height: 2px;
        background: linear-gradient(90deg, transparent, #00eaff, #8b00ff, transparent);
        margin-bottom: 30px;
        box-shadow: 0 0 15px #00d9ff;
    }

    .product-group {
        margin-bottom: 22px;
    }

    .product-group label {
        display: block;
        margin-bottom: 9px;
        color: #8beaff;
        font-size: 14px;
        letter-spacing: 1px;
    }

    .product-group input,
    .product-group textarea {
        width: 100%;
        padding: 13px 15px;
        color: #eafaff;
        background: #080f20;
        border: 1px solid #234b78;
        border-radius: 8px;
        outline: none;
        transition: 0.3s;
    }

    .product-group textarea {
        min-height: 110px;
        resize: vertical;
    }

    .product-group input:focus,
    .product-group textarea:focus {
        border-color: #00eaff;
        box-shadow: 0 0 15px #00cfff55;
        background: #0b1730;
    }

    .system-button {
        width: 100%;
        padding: 15px;
        border: 1px solid #00eaff;
        border-radius: 8px;
        background: linear-gradient(90deg, #063a75, #351078);
        color: white;
        font-size: 16px;
        font-weight: bold;
        letter-spacing: 3px;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 0 15px #0066ff44;
    }

    .system-button:hover {
        background: linear-gradient(90deg, #007bff, #7900ff);
        box-shadow: 0 0 30px #00cfff88;
        transform: translateY(-3px);
    }

    .system-status {
        text-align: center;
        color: #7c9cbd;
        font-size: 11px;
        margin-top: 20px;
        letter-spacing: 2px;
    }

    @keyframes rotateCircle {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes gridMove {
        from { background-position: 0 0; }
        to { background-position: 40px 40px; }
    }

    @keyframes panelGlow {
        from { box-shadow: 0 0 20px #005dff33, 0 0 40px #6b00ff22; }
        to { box-shadow: 0 0 35px #00d9ff44, 0 0 60px #6b00ff44; }
    }

    @media (max-width: 600px) {
        .product-panel {
            padding: 25px 20px;
        }

        .system-title {
            font-size: 25px;
        }

        .product-circle {
            width: 350px;
            height: 350px;
        }
    }
</style>

<div class="system-product">

    <div class="product-circle"></div>

    <div class="product-panel">

        <div class="system-title">SYSTEM</div>
        <div class="system-subtitle">PRODUCT MANAGEMENT</div>

        <div class="system-line"></div>

        <form action="{{ route('products.store') }}" method="post">
            @csrf

            <div class="product-group">
                <label for="name">ชื่อสินค้า</label>
                <input type="text" id="name" name="name"
                       placeholder="กรอกชื่อสินค้า..." required>
            </div>

            <div class="product-group">
                <label for="price">ราคาสินค้า</label>
                <input type="number" id="price" name="price"
                       placeholder="กรอกราคาสินค้า..." min="0" step="0.01" required>
            </div>

            <div class="product-group">
                <label for="desc">รายละเอียดสินค้า</label>
                <textarea id="desc" name="desc"
                          placeholder="กรอกรายละเอียดสินค้า..."></textarea>
            </div>

            <div class="product-group">
                <label for="image">ลิงก์รูปภาพสินค้า</label>
                <input type="url" id="image" name="image"
                       placeholder="https://example.com/image.jpg">
            </div>

            <button type="submit" class="system-button">
                ＋ บันทึกสินค้า
            </button>

        </form>

        <div class="system-status">
            SYSTEM ONLINE | NEW PRODUCT REGISTRATION
        </div>

    </div>
</div>

@endsection

