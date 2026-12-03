@extends('layouts.frontend.app')

@section('title','Success')

@section('meta')

   <meta name='subject' content='ecommerce's subject'>
      <meta name='title' content='Success || {{ config('app.name') }}'>
      <meta name='description' content='@if (isset(website()->meta_tag)) {{website()->meta_tag}} @endif'>
      <meta name='keywords' content='@if (isset(website()->meta_keyword)) {{website()->meta_keyword}} @endif'>

      <meta name='copyright' content='websolutionbd24.com'>
      <meta name='author' content='yousuf1648|websolutionbd24.com'>
@endsection

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
        .success_body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f9f9f9;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .success-card {
            background: #ffffff;
            width: 100%;
            max-width: 450px; /* ডেস্কটপে সর্বোচ্চ সাইজ */
            padding: 30px 20px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.08);
            border-top: 5px solid #FF7000; /* আপনার ব্র্যান্ড অরেঞ্জ */
        }

        .icon-box {
            width: 70px;
            height: 70px;
            background: #28a745;
            color: white;
            font-size: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }

        h1 {
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .order-id-badge {
            background: #fff0e1;
            color: #FF7000;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 20px;
        }

        .message-box {
            background: #fdfdfd;
            border: 1px solid #eee;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        p {
            color: #555;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 0;
        }

        .btn-action {
            display: block; /* মোবাইলে বাটন পুরো চওড়া হবে */
            background-color: #FF7000;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0px 4px 10px rgba(255, 112, 0, 0.3);
        }

        /* মোবাইল স্ক্রিনের জন্য বিশেষ পরিবর্তন */
        @media (max-width: 480px) {
            .success-card {
                padding: 25px 15px;
            }
            h1 {
                font-size: 1.3rem;
            }
            p {
                font-size: 0.85rem;
            }
        }
    </style>
@endpush

@section('content')
<section class="success_body">
    <div class="success-card">
        <div class="icon-box">
            <i class="fas fa-shopping-basket"></i>
        </div>

        <h1>অর্ডারটি সফল হয়েছে!</h1>

        <div class="order-id-badge">আইডি: #{{ $order->order_code }}</div>

        <div class="message-box">
            <p>
                প্রিয় গ্রাহক, আপনি সফল ভাবে আপনার অর্ডারটি <strong>Altusbd.com</strong>-এ প্লেস করেছেন।
                অর্ডার চেক করার পর আমরা আপনার ফোনে একটি কনফার্মেশন SMS পাঠাবো।
                তারপর আপনার পণ্যটি কুরিয়ার করা হবে। অনুগ্রহ পুর্বক আমাদের কিছু সময় দিন।
            </p>
        </div>

        <a href="/" class="btn-action">Continue Shopping</a>
    </div>

</section>
@endsection

@push('js')

@endpush
