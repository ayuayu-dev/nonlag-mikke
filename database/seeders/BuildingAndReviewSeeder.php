<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Building;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class BuildingAndReviewSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::first();
        $users = User::all();

        // 整理した桜木町駅周辺の42件（小数点以下7桁）
        $coordinates = [
            [35.4502657, 139.6300258],
            [35.4505232, 139.6297392],
            [35.4503774, 139.6297967],
            [35.4503774, 139.6294832],
            [35.4505245, 139.6294487],
            [35.4503975, 139.6292796],
            [35.4501768, 139.6292632],
            [35.4500164, 139.6293108],
            [35.4497604, 139.6297610],
            [35.4501165, 139.6290547],
            [35.4502176, 139.6291438],
            [35.4498336, 139.6288247],
            [35.4497206, 139.6288777],
            [35.4497050, 139.6287841],
            [35.4487511, 139.6304343],
            [35.4487975, 139.6302940],
            [35.4486862, 139.6306430],
            [35.4486762, 139.6310744],
            [35.4483631, 139.6339342],
            [35.4487658, 139.6338783],
            [35.4489006, 139.6338287],
            [35.4493083, 139.6341803],
            [35.4490034, 139.6343271],
            [35.4488130, 139.6346519],
            [35.4509875, 139.6300172],
            [35.4511759, 139.6298015],
            [35.4510399, 139.6294084],
            [35.4509535, 139.6294293],
            [35.4511051, 139.6293232],
            [35.4513281, 139.6286163],
            [35.4509414, 139.6282033],
            [35.4519819, 139.6287079],
            [35.4519680, 139.6284098],
            [35.4512379, 139.6277094],
            [35.4517183, 139.6273539],
            [35.4495222, 139.6287067],
            [35.4493956, 139.6285044],
            [35.4493543, 139.6286187],
            [35.4491582, 139.6285543],
            [35.4491347, 139.6284262],
            [35.4491096, 139.6283465],
            [35.4519614, 139.6280785],
        ];

        $prefixes = ['サンプルハイツ', 'テストコーポ', 'デモレジデンス', '仮メゾン', 'サンプルコート'];
        $wiringTypes = ['hikari', 'vdsl', 'lan', 'unknown'];
        $comments = [
            'hikari' => '部屋まで光コンセントが来ており、夜間のオンライン対戦も快適でした。',
            'vdsl' => 'VDSL方式のため、時間帯によって速度が落ちることがあります。',
            'lan' => 'LAN配線方式でした。ルーターを繋ぐだけですぐに使えます。',
            'unknown' => 'モジュラージャックのみで方式の記載がありませんでした。',
        ];

        foreach ($coordinates as $index => $coord) {
            $num = $index + 1;
            $prefix = $prefixes[$index % count($prefixes)];

            // 最後の方の3件だけ pending にして審査待ちテスト用に
            $buildingStatus = $num >= 40 ? 'pending' : 'approved';

            $building = Building::create([
                'name' => "{$prefix}桜木町 {$num}号館",
                'prefecture' => '神奈川県',
                'city' => '横浜市中区',
                'address_line' => "桜木町周辺（テスト用サンプル #{$num}）",
                'latitude' => $coord[0],
                'longitude' => $coord[1],
                'status' => $buildingStatus,
                'verified_by' => $buildingStatus === 'approved' ? $admin->id : null,
                'verified_at' => $buildingStatus === 'approved' ? now() : null,
            ]);

            // 口コミを紐付け（偶数番目は2件、奇数番目は1件）
            $reviewCount = ($num % 2 === 0) ? 2 : 1;

            for ($r = 0; $r < $reviewCount; $r++) {
                $wiringType = $wiringTypes[($index + $r) % count($wiringTypes)];
                $user = $users[($index + $r) % $users->count()];

                // 一部だけ pending / rejected を混ぜる
                if ($num === 42) {
                    $reviewStatus = 'pending';
                } elseif ($num === 41 && $r === 0) {
                    $reviewStatus = 'rejected';
                } else {
                    $reviewStatus = 'approved';
                }

                Review::create([
                    'building_id' => $building->id,
                    'user_id' => $user->id,
                    'wiring_type' => $wiringType,
                    'comment' => $comments[$wiringType],
                    'wiring_photo_path' => "samples/sample_{$wiringType}.jpg",
                    'status' => $reviewStatus,
                    'reviewed_by' => $reviewStatus !== 'pending' ? $admin->id : null,
                    'reviewed_at' => $reviewStatus !== 'pending' ? now() : null,
                ]);
            }
        }
    }
}