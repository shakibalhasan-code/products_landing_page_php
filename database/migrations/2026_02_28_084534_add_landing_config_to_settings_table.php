<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Insert default landing page config rows if they don't exist
        $defaults = [
            [
                'key_name'    => 'lp_hero',
                'value'       => json_encode([
                    'enabled'        => true,
                    'heading'        => 'বিচি মুক্ত সিডলেস খেজুর',
                    'badge_text'     => 'ফ্রেশ সুশ্কাল (বিচীছাড়া) খেজুর',
                    'video_url'      => '',
                    'regular_price_label'  => 'রেগুলার মূল্য',
                    'discount_price_label' => 'বর্তমান ডিসকাউন্ট মূল্য',
                    'cta_text'       => 'অর্ডার করতে চাই',
                    'sort'           => 1,
                ]),
                'description' => 'Landing Page: Hero section config (JSON)',
            ],
            [
                'key_name'    => 'lp_timer',
                'value'       => json_encode([
                    'enabled'     => true,
                    'deadline'    => now()->addDays(7)->toDateTimeString(),
                    'sort'        => 2,
                ]),
                'description' => 'Landing Page: Countdown timer config (JSON)',
            ],
            [
                'key_name'    => 'lp_why_buy',
                'value'       => json_encode([
                    'enabled'    => true,
                    'heading'    => 'কেন খাবেন?',
                    'intro'      => 'এই পণ্যটি রাখে প্রচুর পরিমাণ ফাইবার, আয়রন, ভিটামিন এবং ম্যাগনেসিয়ামসহ নানান পুষ্টিগুণ।',
                    'items'      => [
                        'বিচি মুক্ত সিডলেস খেজুর রাখার আইসোফ্ল্যাভোনয়েড ও অ্যান্টি অক্সিডেন্ট থেকে শরীর সুস্থ রাখতে সাহায্য করে।',
                        'রক্তস্বল্পতা রোগীর শরীরে আয়রন ও পুষ্টির যোগান দেয়। এতে থাকা সমূহ পুষ্টি উপাদান আয়রন পরিমাণ, তার ৩১ গ্রাম ১০০ মি.লি।',
                        'এই খেজুরে প্রচুর পরিমাণে ভিটামিন, খনিজ, ক্যালোরিয়াস ও পুষ্টিমান থাকে খেজুরে থেকে অ্যান্টিঅক্সিডেন্ট শরীরে রোগ প্রতিরোধ ক্ষমতা বাড়ায়।',
                        'প্রতিটি চারার সাথে ১০ থেকে ১৫ মিলিগ্রাম ম্যাগনেসিয়াম মজুত, তা উচ্চ রক্তচাপ কমাতে সাহায্য করে।',
                        'কোষ্ঠকাঠিন্যের সমস্যায় ভুগলে ডাক্তার খেজুর ডায়েটে রাখতে পারেন কারণ খেজুরে থাকা প্রাকৃতিক ফাইবার উপকারী।',
                    ],
                    'price_callout' => '১ কেজি ৯০০ টাকা মাত্র',
                    'cta_text'      => 'অর্ডার করতে চাই',
                    'sort'          => 3,
                ]),
                'description' => 'Landing Page: Why Buy section config (JSON)',
            ],
            [
                'key_name'    => 'lp_trust',
                'value'       => json_encode([
                    'enabled'  => true,
                    'heading'  => 'আমাদের কাছে কেনো কিনবেন?',
                    'items'    => [
                        'আমারই নিজে এই গাছের চাষ গাছভাবো সিডলেস খেজুর।',
                        'আমাদের খেজুর এ কোনো কেমিক্যাল নেই বা ইনপেস্টিসাইড নেই।',
                        'অর্ডার করলে আমাদের অফিসে ১ টাকাও অগ্রিম দিতে হবে না।',
                        'সারা বাংলাদেশ কাস্টম হোম ডেলিভারি দেওয়া হয়।',
                        'পণ্য দেখে পরিমাণ বার প্রয়োজন হলে বিনামূল্যে রিটার্ন করতে পারবেন।',
                        'আমাদের কল সাপোর্ট রয়েছে প্রতিদিন সকাল থেকে রাত ৮ টা পর্যন্ত।',
                    ],
                    'sort' => 4,
                ]),
                'description' => 'Landing Page: Trust / Why Us section config (JSON)',
            ],
            [
                'key_name'    => 'lp_contact_bar',
                'value'       => json_encode([
                    'enabled' => true,
                    'text'    => 'যে কোন প্রয়োজনে যোগাযোগ করুন',
                    'sort'    => 5,
                ]),
                'description' => 'Landing Page: Contact bar config (JSON)',
            ],
            [
                'key_name'    => 'lp_order_form',
                'value'       => json_encode([
                    'enabled'  => true,
                    'heading'  => 'অর্ডার করতে নিচের ফর্মটি পূরণ করুন',
                    'sort'     => 6,
                ]),
                'description' => 'Landing Page: Order form section config (JSON)',
            ],
        ];

        foreach ($defaults as $row) {
            \DB::table('settings')->insertOrIgnore($row);
        }
    }

    public function down(): void
    {
        \DB::table('settings')->whereIn('key_name', [
            'lp_hero', 'lp_timer', 'lp_why_buy', 'lp_trust', 'lp_contact_bar', 'lp_order_form',
        ])->delete();
    }
};
