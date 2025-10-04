<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI;
use App\Models\Product;

    class ChatbotController extends Controller
    {
        // Hiển thị giao diện chatbot
        public function index()
        {
            return view('chatbot'); // Trả về view chatbot.blade.php
        }

        // Xử lý API chatbot
        public function chat(Request $request)
        {
            $message = $request->input('message');

            if (!$message) {
                return response()->json(['error' => 'Message is required'], 400);
            }

            // Kiểm tra xem người dùng có hỏi về giá sản phẩm không
            $product = Product::where('ten_sanpham', 'LIKE', "%$message%")->first();

            if ($product) {
                $reply = "Sản phẩm {$product->ten_sanpham} có giá {$product->gia_moi} VND. Bạn có muốn mua không?";
                return response()->json(['reply' => $reply]);
            }

            // Nếu không có sản phẩm, gọi OpenAI để trả lời chung
            $client = OpenAI::client(env('OPENAI_API_KEY'));
            $response = $client->chat()->create([
                'model' => 'gpt-3.5-turbo',
                'messages' => [
                    ['role' => 'system', 'content' => 'Bạn là một trợ lý AI cho cửa hàng.'],
                    ['role' => 'user', 'content' => $message]
                ]
            ]);

            return response()->json(['reply' => $response->choices[0]->message->content]);
        }
    }
