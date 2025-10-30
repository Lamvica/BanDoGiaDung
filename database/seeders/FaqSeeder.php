<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faqs = [
            [
                'cau_hoi' => 'Giờ làm việc của shop là gì?',
                'cau_tra_loi' => 'Shop hoạt động từ 8h sáng đến 17h chiều, thứ 2 đến thứ 6. Thứ 7 và Chủ nhật từ 9h sáng đến 16h chiều.',
                'is_active' => true,
                'sort_order' => 1
            ],
            [
                'cau_hoi' => 'Phí ship bao nhiêu?',
                'cau_tra_loi' => 'Phí ship nội thành: 30.000 VNĐ. Phí ship ngoại thành: 50.000 VNĐ. Miễn phí ship cho đơn hàng từ 500.000 VNĐ.',
                'is_active' => true,
                'sort_order' => 2
            ],
            [
                'cau_hoi' => 'Chính sách đổi trả như thế nào?',
                'cau_tra_loi' => 'Chúng tôi hỗ trợ đổi trả trong vòng 7 ngày kể từ ngày nhận hàng. Sản phẩm phải còn nguyên vẹn, chưa sử dụng.',
                'is_active' => true,
                'sort_order' => 3
            ],
            [
                'cau_hoi' => 'Làm sao để liên hệ hỗ trợ?',
                'cau_tra_loi' => 'Bạn có thể liên hệ qua hotline: 0123456789, email: support@shop.com hoặc sử dụng chatbox trên website.',
                'is_active' => true,
                'sort_order' => 4
            ],
            [
                'cau_hoi' => 'Thời gian giao hàng bao lâu?',
                'cau_tra_loi' => 'Đơn hàng nội thành: 1-2 ngày làm việc. Đơn hàng ngoại thành: 3-5 ngày làm việc. Miễn phí ship cho đơn hàng từ 500.000 VNĐ.',
                'is_active' => true,
                'sort_order' => 5
            ],
            [
                'cau_hoi' => 'Có hỗ trợ thanh toán online không?',
                'cau_tra_loi' => 'Có, chúng tôi hỗ trợ thanh toán qua MoMo, COD (thanh toán khi nhận hàng) và các phương thức khác.',
                'is_active' => true,
                'sort_order' => 6
            ]
        ];

        foreach ($faqs as $faq) {
            Faq::create($faq);
        }
    }
}
