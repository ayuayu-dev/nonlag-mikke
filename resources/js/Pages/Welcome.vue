<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
}>();

const form = useForm({
    keyword: '',
});

const submitSearch = () => {
    // 今後マップ検索画面のルートを作成したら、ここに遷移処理を追加します
    console.log('検索キーワード:', form.keyword);
};
</script>

<template>
    <Head title="のんらぐみっけ！ - 建物別実測Ping値・回線口コミ共有マップ" />

    <div class="min-h-screen flex flex-col justify-center items-center px-4 py-8 bg-[#FAF8F5] text-[#4A3728]">
        <!-- 上部：キャラクター（※後で追加）＆タイトル・キャッチコピー -->
        <div class="flex flex-col items-center text-center mb-6 max-w-lg">
            <!-- 画像を public/images/character.png に配置したら、下のコメントアウトを外してください
            <img
                src="/images/character.png"
                alt="のんらぐみっけ！ 公式キャラクター"
                class="w-28 h-28 object-contain mb-3 drop-shadow-sm rounded-full bg-white p-1.5 border border-[#EFEAE4]"
            />
            -->

            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-wider text-[#4A3728] flex items-center gap-2">
                <span>のんらぐみっけ！</span>
                <span class="text-2xl">🎮📶</span>
            </h1>
            <p class="mt-3 text-base font-bold text-[#4A3728]">
                ラグのない<span class="text-[#3298DC]">理想の部屋</span>、みっけ！
            </p>
            <p class="mt-1.5 text-xs sm:text-sm text-[#6B5344] leading-relaxed">
                ゲーマーみんなでつくる、建物別の実測Ping値・回線口コミ共有マップ。<br class="hidden sm:inline" />
                リアルな回線状況を投稿して、快適な住まいをみんなで見つけよう！
            </p>
        </div>

        <!-- 中央：検索フォームカード -->
        <div class="w-full max-w-md bg-white px-6 py-8 shadow-md rounded-2xl border border-[#EFEAE4]">
            <form @submit.prevent="submitSearch">
                <div>
                    <label for="keyword" class="block text-sm font-bold text-[#4A3728] mb-2">
                        建物名・駅名・エリアで探す
                    </label>
                    <input
                        id="keyword"
                        v-model="form.keyword"
                        type="text"
                        placeholder="例：渋谷区、横浜駅、〇〇マンション"
                        class="w-full rounded-lg border-gray-300 shadow-sm text-sm py-2.5 px-3.5 focus:border-[#3298DC] focus:ring-[#3298DC]"
                    />
                </div>

                <div class="mt-5">
                    <button
                        type="submit"
                        class="w-full flex justify-center items-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-[#3298DC] hover:bg-[#2782BF] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#3298DC] transition"
                    >
                        Ping値を検索する
                    </button>
                </div>
            </form>

            <!-- 下部：ログイン・新規登録導線 -->
            <div v-if="canLogin" class="mt-6 pt-5 border-t border-gray-200 text-center">
                <p class="text-xs text-gray-500 mb-2">
                    回線レビュー・実測Ping値を投稿する方
                </p>
                <div class="flex justify-center items-center gap-3 text-sm font-medium">
                    <Link
                        :href="route('login')"
                        class="text-[#4A3728] underline hover:text-[#3298DC] transition"
                    >
                        ログインはこちら
                    </Link>
                    <span class="text-gray-300">|</span>
                    <Link
                        v-if="canRegister"
                        :href="route('register')"
                        class="text-[#4A3728] underline hover:text-[#3298DC] transition"
                    >
                        新規登録はこちら
                    </Link>
                </div>
            </div>
        </div>
    </div>
</template>