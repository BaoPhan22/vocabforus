<?php

namespace Database\Seeders;

use App\Models\Language;
use App\Models\Level;
use App\Models\Topic;
use App\Models\Vocabulary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class VocabularySeeder extends Seeder
{
    public function run(): void
    {
        $en = Language::updateOrCreate(['code' => 'en'], ['name' => 'Tiếng Anh']);
        $zh = Language::updateOrCreate(['code' => 'zh'], ['name' => 'Tiếng Trung (Giản thể)']);

        $enLevels = [
            ['code' => 'A1', 'name' => 'A1 - Sơ cấp', 'sort_order' => 1],
            ['code' => 'A2', 'name' => 'A2 - Sơ trung cấp', 'sort_order' => 2],
            ['code' => 'B1', 'name' => 'B1 - Trung cấp', 'sort_order' => 3],
            ['code' => 'B2', 'name' => 'B2 - Trung cao cấp', 'sort_order' => 4],
            ['code' => 'C1', 'name' => 'C1 - Cao cấp', 'sort_order' => 5],
            ['code' => 'C2', 'name' => 'C2 - Thành thạo', 'sort_order' => 6],
        ];

        $enLevelModels = [];
        foreach ($enLevels as $levelData) {
            $enLevelModels[$levelData['code']] = Level::updateOrCreate(
                ['language_id' => $en->id, 'code' => $levelData['code']],
                ['name' => $levelData['name'], 'sort_order' => $levelData['sort_order']]
            );
        }

        $zhLevels = [
            ['code' => 'HSK1', 'name' => 'HSK 1', 'sort_order' => 1],
            ['code' => 'HSK2', 'name' => 'HSK 2', 'sort_order' => 2],
            ['code' => 'HSK3', 'name' => 'HSK 3', 'sort_order' => 3],
            ['code' => 'HSK4', 'name' => 'HSK 4', 'sort_order' => 4],
            ['code' => 'HSK5', 'name' => 'HSK 5', 'sort_order' => 5],
            ['code' => 'HSK6', 'name' => 'HSK 6', 'sort_order' => 6],
        ];

        $zhLevelModels = [];
        foreach ($zhLevels as $levelData) {
            $zhLevelModels[$levelData['code']] = Level::updateOrCreate(
                ['language_id' => $zh->id, 'code' => $levelData['code']],
                ['name' => $levelData['name'], 'sort_order' => $levelData['sort_order']]
            );
        }

        $topicNames = [
            'greetings' => 'Giao tiếp cơ bản',
            'family' => 'Gia đình',
            'food' => 'Đồ ăn & Thức uống',
            'work' => 'Công việc & Học tập',
            'travel' => 'Du lịch & Giao thông',
            'daily' => 'Đời sống hàng ngày',
        ];

        $enTopics = [];
        $zhTopics = [];
        foreach ($topicNames as $key => $name) {
            $slug = Str::slug($name);
            $enTopics[$key] = Topic::updateOrCreate(
                ['language_id' => $en->id, 'slug' => $slug],
                ['name' => $name]
            );
            $zhTopics[$key] = Topic::updateOrCreate(
                ['language_id' => $zh->id, 'slug' => $slug],
                ['name' => $name]
            );
        }

        $englishData = [
            'A1' => [
                'greetings' => [
                    ['word' => 'hello', 'phonetic' => '/həˈləʊ/', 'meaning_vi' => 'xin chào', 'part_of_speech' => 'interjection'],
                    ['word' => 'goodbye', 'phonetic' => '/ˌɡʊdˈbaɪ/', 'meaning_vi' => 'tạm biệt', 'part_of_speech' => 'interjection'],
                    ['word' => 'thank you', 'phonetic' => '/ˈθæŋk juː/', 'meaning_vi' => 'cảm ơn', 'part_of_speech' => 'phrase'],
                    ['word' => 'sorry', 'phonetic' => '/ˈsɒri/', 'meaning_vi' => 'xin lỗi', 'part_of_speech' => 'adjective'],
                    ['word' => 'please', 'phonetic' => '/pliːz/', 'meaning_vi' => 'làm ơn, vui lòng', 'part_of_speech' => 'adverb'],
                    ['word' => 'welcome', 'phonetic' => '/ˈwelkəm/', 'meaning_vi' => 'chào mừng', 'part_of_speech' => 'interjection'],
                    ['word' => 'morning', 'phonetic' => '/ˈmɔːnɪŋ/', 'meaning_vi' => 'buổi sáng', 'part_of_speech' => 'noun'],
                    ['word' => 'evening', 'phonetic' => '/ˈiːvnɪŋ/', 'meaning_vi' => 'buổi tối', 'part_of_speech' => 'noun'],
                    ['word' => 'friend', 'phonetic' => '/frend/', 'meaning_vi' => 'bạn bè', 'part_of_speech' => 'noun'],
                    ['word' => 'name', 'phonetic' => '/neɪm/', 'meaning_vi' => 'tên', 'part_of_speech' => 'noun'],
                    ['word' => 'meet', 'phonetic' => '/miːt/', 'meaning_vi' => 'gặp gỡ', 'part_of_speech' => 'verb'],
                    ['word' => 'help', 'phonetic' => '/help/', 'meaning_vi' => 'giúp đỡ', 'part_of_speech' => 'verb'],
                ],
                'family' => [
                    ['word' => 'father', 'phonetic' => '/ˈfɑːðə(r)/', 'meaning_vi' => 'bố, cha', 'part_of_speech' => 'noun'],
                    ['word' => 'mother', 'phonetic' => '/ˈmʌðə(r)/', 'meaning_vi' => 'mẹ', 'part_of_speech' => 'noun'],
                    ['word' => 'brother', 'phonetic' => '/ˈbrʌðə(r)/', 'meaning_vi' => 'anh trai, em trai', 'part_of_speech' => 'noun'],
                    ['word' => 'sister', 'phonetic' => '/ˈsɪstə(r)/', 'meaning_vi' => 'chị gái, em gái', 'part_of_speech' => 'noun'],
                    ['word' => 'parents', 'phonetic' => '/ˈpeərənts/', 'meaning_vi' => 'bố mẹ, phụ huynh', 'part_of_speech' => 'noun'],
                    ['word' => 'family', 'phonetic' => '/ˈfæməli/', 'meaning_vi' => 'gia đình', 'part_of_speech' => 'noun'],
                    ['word' => 'grandfather', 'phonetic' => '/ˈɡrænfɑːðə(r)/', 'meaning_vi' => 'ông nội, ông ngoại', 'part_of_speech' => 'noun'],
                    ['word' => 'grandmother', 'phonetic' => '/ˈɡrænmʌðə(r)/', 'meaning_vi' => 'bà nội, bà ngoại', 'part_of_speech' => 'noun'],
                    ['word' => 'son', 'phonetic' => '/sʌn/', 'meaning_vi' => 'con trai', 'part_of_speech' => 'noun'],
                    ['word' => 'daughter', 'phonetic' => '/ˈdɔːtə(r)/', 'meaning_vi' => 'con gái', 'part_of_speech' => 'noun'],
                    ['word' => 'husband', 'phonetic' => '/ˈhʌzbənd/', 'meaning_vi' => 'chồng', 'part_of_speech' => 'noun'],
                    ['word' => 'wife', 'phonetic' => '/waɪf/', 'meaning_vi' => 'vợ', 'part_of_speech' => 'noun'],
                ],
                'food' => [
                    ['word' => 'water', 'phonetic' => '/ˈwɔːtə(r)/', 'meaning_vi' => 'nước uống', 'part_of_speech' => 'noun'],
                    ['word' => 'rice', 'phonetic' => '/raɪs/', 'meaning_vi' => 'cơm, gạo', 'part_of_speech' => 'noun'],
                    ['word' => 'bread', 'phonetic' => '/bred/', 'meaning_vi' => 'bánh mì', 'part_of_speech' => 'noun'],
                    ['word' => 'milk', 'phonetic' => '/mɪlk/', 'meaning_vi' => 'sữa', 'part_of_speech' => 'noun'],
                    ['word' => 'coffee', 'phonetic' => '/ˈkɒfi/', 'meaning_vi' => 'cà phê', 'part_of_speech' => 'noun'],
                    ['word' => 'tea', 'phonetic' => '/tiː/', 'meaning_vi' => 'trà', 'part_of_speech' => 'noun'],
                    ['word' => 'apple', 'phonetic' => '/ˈæpl/', 'meaning_vi' => 'quả táo', 'part_of_speech' => 'noun'],
                    ['word' => 'banana', 'phonetic' => '/bəˈnɑːnə/', 'meaning_vi' => 'quả chuối', 'part_of_speech' => 'noun'],
                    ['word' => 'chicken', 'phonetic' => '/ˈtʃɪkɪn/', 'meaning_vi' => 'thịt gà', 'part_of_speech' => 'noun'],
                    ['word' => 'fish', 'phonetic' => '/fɪʃ/', 'meaning_vi' => 'cá', 'part_of_speech' => 'noun'],
                    ['word' => 'egg', 'phonetic' => '/eɡ/', 'meaning_vi' => 'quả trứng', 'part_of_speech' => 'noun'],
                    ['word' => 'hungry', 'phonetic' => '/ˈhʌŋɡri/', 'meaning_vi' => 'đói bụng', 'part_of_speech' => 'adjective'],
                ],
                'work' => [
                    ['word' => 'teacher', 'phonetic' => '/ˈtiːtʃə(r)/', 'meaning_vi' => 'giáo viên', 'part_of_speech' => 'noun'],
                    ['word' => 'student', 'phonetic' => '/ˈstjuːdnt/', 'meaning_vi' => 'học sinh, sinh viên', 'part_of_speech' => 'noun'],
                    ['word' => 'school', 'phonetic' => '/skuːl/', 'meaning_vi' => 'trường học', 'part_of_speech' => 'noun'],
                    ['word' => 'book', 'phonetic' => '/bʊk/', 'meaning_vi' => 'quyển sách', 'part_of_speech' => 'noun'],
                    ['word' => 'office', 'phonetic' => '/ˈɒfɪs/', 'meaning_vi' => 'văn phòng', 'part_of_speech' => 'noun'],
                    ['word' => 'study', 'phonetic' => '/ˈstʌdi/', 'meaning_vi' => 'học tập', 'part_of_speech' => 'verb'],
                    ['word' => 'write', 'phonetic' => '/raɪt/', 'meaning_vi' => 'viết', 'part_of_speech' => 'verb'],
                    ['word' => 'read', 'phonetic' => '/riːd/', 'meaning_vi' => 'đọc', 'part_of_speech' => 'verb'],
                ],
                'travel' => [
                    ['word' => 'bus', 'phonetic' => '/bʌs/', 'meaning_vi' => 'xe buýt', 'part_of_speech' => 'noun'],
                    ['word' => 'train', 'phonetic' => '/treɪn/', 'meaning_vi' => 'tàu hỏa', 'part_of_speech' => 'noun'],
                    ['word' => 'airport', 'phonetic' => '/ˈeəpɔːt/', 'meaning_vi' => 'sân bay', 'part_of_speech' => 'noun'],
                    ['word' => 'hotel', 'phonetic' => '/həʊˈtel/', 'meaning_vi' => 'khách sạn', 'part_of_speech' => 'noun'],
                    ['word' => 'ticket', 'phonetic' => '/ˈtɪkɪt/', 'meaning_vi' => 'vé', 'part_of_speech' => 'noun'],
                    ['word' => 'map', 'phonetic' => '/mæp/', 'meaning_vi' => 'bản đồ', 'part_of_speech' => 'noun'],
                    ['word' => 'street', 'phonetic' => '/striːt/', 'meaning_vi' => 'con đường, phố', 'part_of_speech' => 'noun'],
                    ['word' => 'walk', 'phonetic' => '/wɔːk/', 'meaning_vi' => 'đi bộ', 'part_of_speech' => 'verb'],
                ],
                'daily' => [
                    ['word' => 'house', 'phonetic' => '/haʊs/', 'meaning_vi' => 'ngôi nhà', 'part_of_speech' => 'noun'],
                    ['word' => 'phone', 'phonetic' => '/fəʊn/', 'meaning_vi' => 'điện thoại', 'part_of_speech' => 'noun'],
                    ['word' => 'clock', 'phonetic' => '/klɒk/', 'meaning_vi' => 'đồng hồ treo tường', 'part_of_speech' => 'noun'],
                    ['word' => 'sleep', 'phonetic' => '/sliːp/', 'meaning_vi' => 'ngủ', 'part_of_speech' => 'verb'],
                    ['word' => 'wake up', 'phonetic' => '/weɪk ʌp/', 'meaning_vi' => 'thức dậy', 'part_of_speech' => 'verb'],
                    ['word' => 'clean', 'phonetic' => '/kliːn/', 'meaning_vi' => 'sạch sẽ, dọn dẹp', 'part_of_speech' => 'adjective'],
                    ['word' => 'happy', 'phonetic' => '/ˈhæpi/', 'meaning_vi' => 'vui vẻ, hạnh phúc', 'part_of_speech' => 'adjective'],
                    ['word' => 'weather', 'phonetic' => '/ˈweðə(r)/', 'meaning_vi' => 'thời tiết', 'part_of_speech' => 'noun'],
                ],
            ],
            'A2' => [
                'greetings' => [
                    ['word' => 'conversation', 'phonetic' => '/ˌkɒnvəˈseɪʃn/', 'meaning_vi' => 'cuộc trò chuyện', 'part_of_speech' => 'noun'],
                    ['word' => 'introduce', 'phonetic' => '/ˌɪntrəˈdjuːs/', 'meaning_vi' => 'giới thiệu', 'part_of_speech' => 'verb'],
                    ['word' => 'invite', 'phonetic' => '/ɪnˈvaɪt/', 'meaning_vi' => 'mời', 'part_of_speech' => 'verb'],
                    ['word' => 'polite', 'phonetic' => '/pəˈlaɪt/', 'meaning_vi' => 'lịch sự', 'part_of_speech' => 'adjective'],
                    ['word' => 'message', 'phonetic' => '/ˈmesɪdʒ/', 'meaning_vi' => 'tin nhắn', 'part_of_speech' => 'noun'],
                ],
                'family' => [
                    ['word' => 'cousin', 'phonetic' => '/ˈkʌzn/', 'meaning_vi' => 'anh/chị/em họ', 'part_of_speech' => 'noun'],
                    ['word' => 'uncle', 'phonetic' => '/ˈʌŋkl/', 'meaning_vi' => 'chú, bác, cậu', 'part_of_speech' => 'noun'],
                    ['word' => 'aunt', 'phonetic' => '/ɑːnt/', 'meaning_vi' => 'cô, dì, bác gái', 'part_of_speech' => 'noun'],
                    ['word' => 'neighbor', 'phonetic' => '/ˈneɪbə(r)/', 'meaning_vi' => 'hàng xóm', 'part_of_speech' => 'noun'],
                    ['word' => 'wedding', 'phonetic' => '/ˈwedɪŋ/', 'meaning_vi' => 'đám cưới', 'part_of_speech' => 'noun'],
                ],
                'food' => [
                    ['word' => 'breakfast', 'phonetic' => '/ˈbrekfəst/', 'meaning_vi' => 'bữa sáng', 'part_of_speech' => 'noun'],
                    ['word' => 'delicious', 'phonetic' => '/dɪˈlɪʃəs/', 'meaning_vi' => 'ngon miệng', 'part_of_speech' => 'adjective'],
                    ['word' => 'vegetable', 'phonetic' => '/ˈvedʒtəbl/', 'meaning_vi' => 'rau củ', 'part_of_speech' => 'noun'],
                    ['word' => 'restaurant', 'phonetic' => '/ˈrestrɒnt/', 'meaning_vi' => 'nhà hàng', 'part_of_speech' => 'noun'],
                    ['word' => 'menu', 'phonetic' => '/ˈmenjuː/', 'meaning_vi' => 'thực đơn', 'part_of_speech' => 'noun'],
                ],
                'work' => [
                    ['word' => 'meeting', 'phonetic' => '/ˈmiːtɪŋ/', 'meaning_vi' => 'cuộc họp', 'part_of_speech' => 'noun'],
                    ['word' => 'manager', 'phonetic' => '/ˈmænɪdʒə(r)/', 'meaning_vi' => 'quản lý', 'part_of_speech' => 'noun'],
                    ['word' => 'homework', 'phonetic' => '/ˈhəʊmwɜːk/', 'meaning_vi' => 'bài tập về nhà', 'part_of_speech' => 'noun'],
                    ['word' => 'salary', 'phonetic' => '/ˈsæləri/', 'meaning_vi' => 'tiền lương', 'part_of_speech' => 'noun'],
                    ['word' => 'company', 'phonetic' => '/ˈkʌmpəni/', 'meaning_vi' => 'công ty', 'part_of_speech' => 'noun'],
                ],
                'travel' => [
                    ['word' => 'passport', 'phonetic' => '/ˈpɑːspɔːt/', 'meaning_vi' => 'hộ chiếu', 'part_of_speech' => 'noun'],
                    ['word' => 'luggage', 'phonetic' => '/ˈlʌɡɪdʒ/', 'meaning_vi' => 'hành lý', 'part_of_speech' => 'noun'],
                    ['word' => 'flight', 'phonetic' => '/flaɪt/', 'meaning_vi' => 'chuyến bay', 'part_of_speech' => 'noun'],
                    ['word' => 'passenger', 'phonetic' => '/ˈpæsɪndʒə(r)/', 'meaning_vi' => 'hành khách', 'part_of_speech' => 'noun'],
                    ['word' => 'tourist', 'phonetic' => '/ˈtʊərɪst/', 'meaning_vi' => 'khách du lịch', 'part_of_speech' => 'noun'],
                ],
                'daily' => [
                    ['word' => 'schedule', 'phonetic' => '/ˈʃedjuːl/', 'meaning_vi' => 'lịch trình', 'part_of_speech' => 'noun'],
                    ['word' => 'exercise', 'phonetic' => '/ˈeksəsaɪz/', 'meaning_vi' => 'tập thể dục', 'part_of_speech' => 'noun'],
                    ['word' => 'shopping', 'phonetic' => '/ˈʃɒpɪŋ/', 'meaning_vi' => 'mua sắm', 'part_of_speech' => 'noun'],
                    ['word' => 'tired', 'phonetic' => '/ˈtaɪəd/', 'meaning_vi' => 'mệt mỏi', 'part_of_speech' => 'adjective'],
                    ['word' => 'borrow', 'phonetic' => '/ˈbɒrəʊ/', 'meaning_vi' => 'mượn', 'part_of_speech' => 'verb'],
                ],
            ],
            'B1' => [
                'greetings' => [
                    ['word' => 'apologize', 'phonetic' => '/əˈpɒlədʒaɪz/', 'meaning_vi' => 'xin lỗi (trang trọng)', 'part_of_speech' => 'verb'],
                    ['word' => 'recommend', 'phonetic' => '/ˌrekəˈmend/', 'meaning_vi' => 'đề xuất, gợi ý', 'part_of_speech' => 'verb'],
                    ['word' => 'opinion', 'phonetic' => '/əˈpɪnjən/', 'meaning_vi' => 'ý kiến, quan điểm', 'part_of_speech' => 'noun'],
                    ['word' => 'persuade', 'phonetic' => '/pəˈsweɪd/', 'meaning_vi' => 'thuyết phục', 'part_of_speech' => 'verb'],
                    ['word' => 'confident', 'phonetic' => '/ˈkɒnfɪdənt/', 'meaning_vi' => 'tự tin', 'part_of_speech' => 'adjective'],
                ],
                'work' => [
                    ['word' => 'deadline', 'phonetic' => '/ˈdedlaɪn/', 'meaning_vi' => 'hạn chót', 'part_of_speech' => 'noun'],
                    ['word' => 'colleague', 'phonetic' => '/ˈkɒliːɡ/', 'meaning_vi' => 'đồng nghiệp', 'part_of_speech' => 'noun'],
                    ['word' => 'experience', 'phonetic' => '/ɪkˈspɪəriəns/', 'meaning_vi' => 'kinh nghiệm', 'part_of_speech' => 'noun'],
                    ['word' => 'interview', 'phonetic' => '/ˈɪntəvjuː/', 'meaning_vi' => 'phỏng vấn', 'part_of_speech' => 'noun'],
                    ['word' => 'promotion', 'phonetic' => '/prəˈməʊʃn/', 'meaning_vi' => 'thăng chức', 'part_of_speech' => 'noun'],
                    ['word' => 'achieve', 'phonetic' => '/əˈtʃiːv/', 'meaning_vi' => 'đạt được', 'part_of_speech' => 'verb'],
                    ['word' => 'responsible', 'phonetic' => '/rɪˈspɒnsəbl/', 'meaning_vi' => 'có trách nhiệm', 'part_of_speech' => 'adjective'],
                ],
                'travel' => [
                    ['word' => 'destination', 'phonetic' => '/ˌdestɪˈneɪʃn/', 'meaning_vi' => 'điểm đến', 'part_of_speech' => 'noun'],
                    ['word' => 'accommodation', 'phonetic' => '/əˌkɒməˈdeɪʃn/', 'meaning_vi' => 'chỗ ở, lưu trú', 'part_of_speech' => 'noun'],
                    ['word' => 'departure', 'phonetic' => '/dɪˈpɑːtʃə(r)/', 'meaning_vi' => 'khởi hành', 'part_of_speech' => 'noun'],
                    ['word' => 'currency', 'phonetic' => '/ˈkʌrənsi/', 'meaning_vi' => 'tiền tệ', 'part_of_speech' => 'noun'],
                    ['word' => 'souvenir', 'phonetic' => '/ˌsuːvəˈnɪə(r)/', 'meaning_vi' => 'quà lưu niệm', 'part_of_speech' => 'noun'],
                    ['word' => 'explore', 'phonetic' => '/ɪkˈsplɔː(r)/', 'meaning_vi' => 'khám phá', 'part_of_speech' => 'verb'],
                ],
                'daily' => [
                    ['word' => 'habit', 'phonetic' => '/ˈhæbɪt/', 'meaning_vi' => 'thói quen', 'part_of_speech' => 'noun'],
                    ['word' => 'convenient', 'phonetic' => '/kənˈviːniənt/', 'meaning_vi' => 'tiện lợi', 'part_of_speech' => 'adjective'],
                    ['word' => 'environment', 'phonetic' => '/ɪnˈvaɪrənmənt/', 'meaning_vi' => 'môi trường', 'part_of_speech' => 'noun'],
                    ['word' => 'improve', 'phonetic' => '/ɪmˈpruːv/', 'meaning_vi' => 'cải thiện', 'part_of_speech' => 'verb'],
                    ['word' => 'decision', 'phonetic' => '/dɪˈsɪʒn/', 'meaning_vi' => 'quyết định', 'part_of_speech' => 'noun'],
                    ['word' => 'solution', 'phonetic' => '/səˈluːʃn/', 'meaning_vi' => 'giải pháp', 'part_of_speech' => 'noun'],
                ],
                'food' => [
                    ['word' => 'ingredient', 'phonetic' => '/ɪnˈɡriːdiənt/', 'meaning_vi' => 'nguyên liệu', 'part_of_speech' => 'noun'],
                    ['word' => 'recipe', 'phonetic' => '/ˈresəpi/', 'meaning_vi' => 'công thức nấu ăn', 'part_of_speech' => 'noun'],
                    ['word' => 'nutrition', 'phonetic' => '/njuˈtrɪʃn/', 'meaning_vi' => 'dinh dưỡng', 'part_of_speech' => 'noun'],
                    ['word' => 'vegetarian', 'phonetic' => '/ˌvedʒəˈteəriən/', 'meaning_vi' => 'người ăn chay', 'part_of_speech' => 'noun'],
                    ['word' => 'spicy', 'phonetic' => '/ˈspaɪsi/', 'meaning_vi' => 'cay', 'part_of_speech' => 'adjective'],
                    ['word' => 'appetite', 'phonetic' => '/ˈæpɪtaɪt/', 'meaning_vi' => 'cảm giác thèm ăn', 'part_of_speech' => 'noun'],
                ],
            ],
            'B2' => [
                'work' => [
                    ['word' => 'collaborate', 'phonetic' => '/kəˈlæbəreɪt/', 'meaning_vi' => 'hợp tác', 'part_of_speech' => 'verb'],
                    ['word' => 'negotiate', 'phonetic' => '/nɪˈɡəʊʃieɪt/', 'meaning_vi' => 'đàm phán, thương lượng', 'part_of_speech' => 'verb'],
                    ['word' => 'productivity', 'phonetic' => '/ˌprɒdʌkˈtɪvəti/', 'meaning_vi' => 'năng suất', 'part_of_speech' => 'noun'],
                    ['word' => 'strategy', 'phonetic' => '/ˈstrætədʒi/', 'meaning_vi' => 'chiến lược', 'part_of_speech' => 'noun'],
                    ['word' => 'efficient', 'phonetic' => '/ɪˈfɪʃnt/', 'meaning_vi' => 'hiệu quả', 'part_of_speech' => 'adjective'],
                    ['word' => 'implement', 'phonetic' => '/ˈɪmplɪment/', 'meaning_vi' => 'triển khai, thực thi', 'part_of_speech' => 'verb'],
                    ['word' => 'evaluate', 'phonetic' => '/ɪˈvæljueɪt/', 'meaning_vi' => 'đánh giá', 'part_of_speech' => 'verb'],
                    ['word' => 'priority', 'phonetic' => '/praɪˈɒrəti/', 'meaning_vi' => 'sự ưu tiên', 'part_of_speech' => 'noun'],
                ],
                'daily' => [
                    ['word' => 'sustainable', 'phonetic' => '/səˈsteɪnəbl/', 'meaning_vi' => 'bền vững', 'part_of_speech' => 'adjective'],
                    ['word' => 'perspective', 'phonetic' => '/pəˈspektɪv/', 'meaning_vi' => 'góc nhìn, quan điểm', 'part_of_speech' => 'noun'],
                    ['word' => 'consequence', 'phonetic' => '/ˈkɒnsɪkwəns/', 'meaning_vi' => 'hậu quả, kết quả', 'part_of_speech' => 'noun'],
                    ['word' => 'significant', 'phonetic' => '/sɪɡˈnɪfɪkənt/', 'meaning_vi' => 'đáng kể, quan trọng', 'part_of_speech' => 'adjective'],
                    ['word' => 'adapt', 'phonetic' => '/əˈdæpt/', 'meaning_vi' => 'thích nghi', 'part_of_speech' => 'verb'],
                    ['word' => 'maintain', 'phonetic' => '/meɪnˈteɪn/', 'meaning_vi' => 'duy trì', 'part_of_speech' => 'verb'],
                    ['word' => 'consume', 'phonetic' => '/kənˈsjuːm/', 'meaning_vi' => 'tiêu thụ', 'part_of_speech' => 'verb'],
                    ['word' => 'flexible', 'phonetic' => '/ˈfleksəbl/', 'meaning_vi' => 'linh hoạt', 'part_of_speech' => 'adjective'],
                ],
                'travel' => [
                    ['word' => 'itinerary', 'phonetic' => '/aɪˈtɪnərəri/', 'meaning_vi' => 'lịch trình chuyến đi', 'part_of_speech' => 'noun'],
                    ['word' => 'customs', 'phonetic' => '/ˈkʌstəmz/', 'meaning_vi' => 'hải quan', 'part_of_speech' => 'noun'],
                    ['word' => 'scenery', 'phonetic' => '/ˈsiːnəri/', 'meaning_vi' => 'phong cảnh', 'part_of_speech' => 'noun'],
                    ['word' => 'hospitality', 'phonetic' => '/ˌhɒspɪˈtæləti/', 'meaning_vi' => 'lòng hiếu khách', 'part_of_speech' => 'noun'],
                    ['word' => 'commute', 'phonetic' => '/kəˈmjuːt/', 'meaning_vi' => 'di chuyển đi làm hằng ngày', 'part_of_speech' => 'verb'],
                    ['word' => 'embark', 'phonetic' => '/ɪmˈbɑːk/', 'meaning_vi' => 'lên tàu/máy bay, bắt đầu', 'part_of_speech' => 'verb'],
                    ['word' => 'remote', 'phonetic' => '/rɪˈməʊt/', 'meaning_vi' => 'xa xôi, hẻo lánh', 'part_of_speech' => 'adjective'],
                    ['word' => 'landmark', 'phonetic' => '/ˈlændmɑːk/', 'meaning_vi' => 'địa danh nổi tiếng', 'part_of_speech' => 'noun'],
                ],
            ],
        ];

        $this->seedLanguageVocab($en->id, $enLevelModels, $enTopics, $englishData);

        $chineseData = [
            'HSK1' => [
                'greetings' => [
                    ['word' => '你好', 'phonetic' => 'nǐ hǎo', 'meaning_vi' => 'xin chào', 'part_of_speech' => 'phrase'],
                    ['word' => '再见', 'phonetic' => 'zàijiàn', 'meaning_vi' => 'tạm biệt', 'part_of_speech' => 'verb'],
                    ['word' => '谢谢', 'phonetic' => 'xièxie', 'meaning_vi' => 'cảm ơn', 'part_of_speech' => 'verb'],
                    ['word' => '不客气', 'phonetic' => 'bú kèqi', 'meaning_vi' => 'đừng khách sáo', 'part_of_speech' => 'phrase'],
                    ['word' => '对不起', 'phonetic' => 'duìbuqǐ', 'meaning_vi' => 'xin lỗi', 'part_of_speech' => 'phrase'],
                    ['word' => '没关系', 'phonetic' => 'méi guānxi', 'meaning_vi' => 'không sao đâu', 'part_of_speech' => 'phrase'],
                    ['word' => '请', 'phonetic' => 'qǐng', 'meaning_vi' => 'mời, xin vui lòng', 'part_of_speech' => 'verb'],
                    ['word' => '名字', 'phonetic' => 'míngzi', 'meaning_vi' => 'tên', 'part_of_speech' => 'noun'],
                    ['word' => '朋友', 'phonetic' => 'péngyou', 'meaning_vi' => 'bạn bè', 'part_of_speech' => 'noun'],
                    ['word' => '老师', 'phonetic' => 'lǎoshī', 'meaning_vi' => 'giáo viên', 'part_of_speech' => 'noun'],
                    ['word' => '学生', 'phonetic' => 'xuésheng', 'meaning_vi' => 'học sinh, sinh viên', 'part_of_speech' => 'noun'],
                    ['word' => '高兴', 'phonetic' => 'gāoxìng', 'meaning_vi' => 'vui vẻ, vui mừng', 'part_of_speech' => 'adjective'],
                ],
                'family' => [
                    ['word' => '爸爸', 'phonetic' => 'bàba', 'meaning_vi' => 'bố, cha', 'part_of_speech' => 'noun'],
                    ['word' => '妈妈', 'phonetic' => 'māma', 'meaning_vi' => 'mẹ', 'part_of_speech' => 'noun'],
                    ['word' => '哥哥', 'phonetic' => 'gēge', 'meaning_vi' => 'anh trai', 'part_of_speech' => 'noun'],
                    ['word' => '姐姐', 'phonetic' => 'jiějie', 'meaning_vi' => 'chị gái', 'part_of_speech' => 'noun'],
                    ['word' => '弟弟', 'phonetic' => 'dìdi', 'meaning_vi' => 'em trai', 'part_of_speech' => 'noun'],
                    ['word' => '妹妹', 'phonetic' => 'mèimei', 'meaning_vi' => 'em gái', 'part_of_speech' => 'noun'],
                    ['word' => '家', 'phonetic' => 'jiā', 'meaning_vi' => 'nhà, gia đình', 'part_of_speech' => 'noun'],
                    ['word' => '儿子', 'phonetic' => 'érzi', 'meaning_vi' => 'con trai', 'part_of_speech' => 'noun'],
                    ['word' => '女儿', 'phonetic' => 'nǚ\'ér', 'meaning_vi' => 'con gái', 'part_of_speech' => 'noun'],
                    ['word' => '先生', 'phonetic' => 'xiānsheng', 'meaning_vi' => 'ông, ngài, chồng', 'part_of_speech' => 'noun'],
                    ['word' => '小姐', 'phonetic' => 'xiǎojiě', 'meaning_vi' => 'cô, tiểu thư', 'part_of_speech' => 'noun'],
                    ['word' => '爱', 'phonetic' => 'ài', 'meaning_vi' => 'yêu thương', 'part_of_speech' => 'verb'],
                ],
                'food' => [
                    ['word' => '水', 'phonetic' => 'shuǐ', 'meaning_vi' => 'nước', 'part_of_speech' => 'noun'],
                    ['word' => '茶', 'phonetic' => 'chá', 'meaning_vi' => 'trà', 'part_of_speech' => 'noun'],
                    ['word' => '米饭', 'phonetic' => 'mǐfàn', 'meaning_vi' => 'cơm trắng', 'part_of_speech' => 'noun'],
                    ['word' => '苹果', 'phonetic' => 'píngguǒ', 'meaning_vi' => 'quả táo', 'part_of_speech' => 'noun'],
                    ['word' => '水果', 'phonetic' => 'shuǐguǒ', 'meaning_vi' => 'trái cây, hoa quả', 'part_of_speech' => 'noun'],
                    ['word' => '菜', 'phonetic' => 'cài', 'meaning_vi' => 'rau, món ăn', 'part_of_speech' => 'noun'],
                    ['word' => '杯子', 'phonetic' => 'bēizi', 'meaning_vi' => 'cái cốc, cái ly', 'part_of_speech' => 'noun'],
                    ['word' => '饭馆', 'phonetic' => 'fànguǎn', 'meaning_vi' => 'quán ăn, nhà hàng', 'part_of_speech' => 'noun'],
                    ['word' => '吃', 'phonetic' => 'chī', 'meaning_vi' => 'ăn', 'part_of_speech' => 'verb'],
                    ['word' => '喝', 'phonetic' => 'hē', 'meaning_vi' => 'uống', 'part_of_speech' => 'verb'],
                    ['word' => '好吃', 'phonetic' => 'hǎochī', 'meaning_vi' => 'ngon miệng', 'part_of_speech' => 'adjective'],
                    ['word' => '热', 'phonetic' => 'rè', 'meaning_vi' => 'nóng', 'part_of_speech' => 'adjective'],
                ],
                'work' => [
                    ['word' => '学习', 'phonetic' => 'xuéxí', 'meaning_vi' => 'học tập', 'part_of_speech' => 'verb'],
                    ['word' => '学校', 'phonetic' => 'xuéxiào', 'meaning_vi' => 'trường học', 'part_of_speech' => 'noun'],
                    ['word' => '工作', 'phonetic' => 'gōngzuò', 'meaning_vi' => 'công việc, làm việc', 'part_of_speech' => 'noun'],
                    ['word' => '书', 'phonetic' => 'shū', 'meaning_vi' => 'sách', 'part_of_speech' => 'noun'],
                    ['word' => '电脑', 'phonetic' => 'diànnǎo', 'meaning_vi' => 'máy tính', 'part_of_speech' => 'noun'],
                    ['word' => '写', 'phonetic' => 'xiě', 'meaning_vi' => 'viết', 'part_of_speech' => 'verb'],
                    ['word' => '读', 'phonetic' => 'dú', 'meaning_vi' => 'đọc', 'part_of_speech' => 'verb'],
                    ['word' => '汉语', 'phonetic' => 'Hànyǔ', 'meaning_vi' => 'tiếng Hán', 'part_of_speech' => 'noun'],
                ],
                'travel' => [
                    ['word' => '飞机', 'phonetic' => 'fēijī', 'meaning_vi' => 'máy bay', 'part_of_speech' => 'noun'],
                    ['word' => '出租车', 'phonetic' => 'chūzūchē', 'meaning_vi' => 'xe taxi', 'part_of_speech' => 'noun'],
                    ['word' => '火车站', 'phonetic' => 'huǒchēzhàn', 'meaning_vi' => 'ga tàu hỏa', 'part_of_speech' => 'noun'],
                    ['word' => '去', 'phonetic' => 'qù', 'meaning_vi' => 'đi', 'part_of_speech' => 'verb'],
                    ['word' => '来', 'phonetic' => 'lái', 'meaning_vi' => 'đến', 'part_of_speech' => 'verb'],
                    ['word' => '回', 'phonetic' => 'huí', 'meaning_vi' => 'trở về', 'part_of_speech' => 'verb'],
                    ['word' => '北京', 'phonetic' => 'Běijīng', 'meaning_vi' => 'Bắc Kinh', 'part_of_speech' => 'noun'],
                    ['word' => '中国', 'phonetic' => 'Zhōngguó', 'meaning_vi' => 'Trung Quốc', 'part_of_speech' => 'noun'],
                ],
                'daily' => [
                    ['word' => '天气', 'phonetic' => 'tiānqì', 'meaning_vi' => 'thời tiết', 'part_of_speech' => 'noun'],
                    ['word' => '下雨', 'phonetic' => 'xiàyǔ', 'meaning_vi' => 'trời mưa', 'part_of_speech' => 'verb'],
                    ['word' => '睡觉', 'phonetic' => 'shuìjiào', 'meaning_vi' => 'đi ngủ', 'part_of_speech' => 'verb'],
                    ['word' => '打电话', 'phonetic' => 'dǎ diànhuà', 'meaning_vi' => 'gọi điện thoại', 'part_of_speech' => 'verb'],
                    ['word' => '看电视', 'phonetic' => 'kàn diànshì', 'meaning_vi' => 'xem tivi', 'part_of_speech' => 'verb'],
                    ['word' => '买', 'phonetic' => 'mǎi', 'meaning_vi' => 'mua', 'part_of_speech' => 'verb'],
                    ['word' => '衣服', 'phonetic' => 'yīfu', 'meaning_vi' => 'quần áo', 'part_of_speech' => 'noun'],
                    ['word' => '钱', 'phonetic' => 'qián', 'meaning_vi' => 'tiền', 'part_of_speech' => 'noun'],
                ],
            ],
            'HSK2' => [
                'greetings' => [
                    ['word' => '欢迎', 'phonetic' => 'huānyíng', 'meaning_vi' => 'hoan nghênh, chào mừng', 'part_of_speech' => 'verb'],
                    ['word' => '介绍', 'phonetic' => 'jièshào', 'meaning_vi' => 'giới thiệu', 'part_of_speech' => 'verb'],
                    ['word' => '帮助', 'phonetic' => 'bāngzhù', 'meaning_vi' => 'giúp đỡ', 'part_of_speech' => 'verb'],
                    ['word' => '说话', 'phonetic' => 'shuōhuà', 'meaning_vi' => 'nói chuyện', 'part_of_speech' => 'verb'],
                    ['word' => '问题', 'phonetic' => 'wèntí', 'meaning_vi' => 'vấn đề, câu hỏi', 'part_of_speech' => 'noun'],
                ],
                'family' => [
                    ['word' => '丈夫', 'phonetic' => 'zhàngfu', 'meaning_vi' => 'chồng', 'part_of_speech' => 'noun'],
                    ['word' => '妻子', 'phonetic' => 'qīzi', 'meaning_vi' => 'vợ', 'part_of_speech' => 'noun'],
                    ['word' => '孩子', 'phonetic' => 'háizi', 'meaning_vi' => 'trẻ em, con cái', 'part_of_speech' => 'noun'],
                    ['word' => '生日', 'phonetic' => 'shēngrì', 'meaning_vi' => 'sinh nhật', 'part_of_speech' => 'noun'],
                    ['word' => '快乐', 'phonetic' => 'kuàilè', 'meaning_vi' => 'vui vẻ, hạnh phúc', 'part_of_speech' => 'adjective'],
                ],
                'food' => [
                    ['word' => '牛奶', 'phonetic' => 'niúnǎi', 'meaning_vi' => 'sữa bò', 'part_of_speech' => 'noun'],
                    ['word' => '鸡蛋', 'phonetic' => 'jīdàn', 'meaning_vi' => 'trứng gà', 'part_of_speech' => 'noun'],
                    ['word' => '面条', 'phonetic' => 'miàntiáo', 'meaning_vi' => 'mì sợi', 'part_of_speech' => 'noun'],
                    ['word' => '西瓜', 'phonetic' => 'xīguā', 'meaning_vi' => 'dưa hấu', 'part_of_speech' => 'noun'],
                    ['word' => '咖啡', 'phonetic' => 'kāfēi', 'meaning_vi' => 'cà phê', 'part_of_speech' => 'noun'],
                ],
                'work' => [
                    ['word' => '公司', 'phonetic' => 'gōngsī', 'meaning_vi' => 'công ty', 'part_of_speech' => 'noun'],
                    ['word' => '考试', 'phonetic' => 'kǎoshì', 'meaning_vi' => 'kỳ thi, thi cử', 'part_of_speech' => 'noun'],
                    ['word' => '准备', 'phonetic' => 'zhǔnbèi', 'meaning_vi' => 'chuẩn bị', 'part_of_speech' => 'verb'],
                    ['word' => '开始', 'phonetic' => 'kāishǐ', 'meaning_vi' => 'bắt đầu', 'part_of_speech' => 'verb'],
                    ['word' => '忙', 'phonetic' => 'máng', 'meaning_vi' => 'bận rộn', 'part_of_speech' => 'adjective'],
                ],
                'travel' => [
                    ['word' => '旅游', 'phonetic' => 'lǚyóu', 'meaning_vi' => 'du lịch', 'part_of_speech' => 'verb'],
                    ['word' => '机场', 'phonetic' => 'jīchǎng', 'meaning_vi' => 'sân bay', 'part_of_speech' => 'noun'],
                    ['word' => '公共汽车', 'phonetic' => 'gōnggòng qìchē', 'meaning_vi' => 'xe buýt', 'part_of_speech' => 'noun'],
                    ['word' => '票', 'phonetic' => 'piào', 'meaning_vi' => 'vé', 'part_of_speech' => 'noun'],
                    ['word' => '路', 'phonetic' => 'lù', 'meaning_vi' => 'con đường', 'part_of_speech' => 'noun'],
                ],
                'daily' => [
                    ['word' => '起床', 'phonetic' => 'qǐchuáng', 'meaning_vi' => 'thức dậy', 'part_of_speech' => 'verb'],
                    ['word' => '运动', 'phonetic' => 'yùndòng', 'meaning_vi' => 'vận động, thể thao', 'part_of_speech' => 'noun'],
                    ['word' => '休息', 'phonetic' => 'xiūxi', 'meaning_vi' => 'nghỉ ngơi', 'part_of_speech' => 'verb'],
                    ['word' => '手机', 'phonetic' => 'shǒujī', 'meaning_vi' => 'điện thoại di động', 'part_of_speech' => 'noun'],
                    ['word' => '便宜', 'phonetic' => 'piányi', 'meaning_vi' => 'rẻ', 'part_of_speech' => 'adjective'],
                ],
            ],
            'HSK3' => [
                'greetings' => [
                    ['word' => '关心', 'phonetic' => 'guānxīn', 'meaning_vi' => 'quan tâm', 'part_of_speech' => 'verb'],
                    ['word' => '决定', 'phonetic' => 'juédìng', 'meaning_vi' => 'quyết định', 'part_of_speech' => 'verb'],
                    ['word' => '同意', 'phonetic' => 'tóngyì', 'meaning_vi' => 'đồng ý', 'part_of_speech' => 'verb'],
                    ['word' => '相信', 'phonetic' => 'xiāngxìn', 'meaning_vi' => 'tin tưởng', 'part_of_speech' => 'verb'],
                    ['word' => '清楚', 'phonetic' => 'qīngchu', 'meaning_vi' => 'rõ ràng', 'part_of_speech' => 'adjective'],
                ],
                'work' => [
                    ['word' => '经理', 'phonetic' => 'jīnglǐ', 'meaning_vi' => 'giám đốc, quản lý', 'part_of_speech' => 'noun'],
                    ['word' => '同事', 'phonetic' => 'tóngshì', 'meaning_vi' => 'đồng nghiệp', 'part_of_speech' => 'noun'],
                    ['word' => '办公室', 'phonetic' => 'bàngōngshì', 'meaning_vi' => 'văn phòng', 'part_of_speech' => 'noun'],
                    ['word' => '会议', 'phonetic' => 'huìyì', 'meaning_vi' => 'cuộc họp, hội nghị', 'part_of_speech' => 'noun'],
                    ['word' => '认真', 'phonetic' => 'rènzhēn', 'meaning_vi' => 'nghiêm túc, chăm chỉ', 'part_of_speech' => 'adjective'],
                    ['word' => '解决', 'phonetic' => 'jiějué', 'meaning_vi' => 'giải quyết', 'part_of_speech' => 'verb'],
                    ['word' => '提高', 'phonetic' => 'tígāo', 'meaning_vi' => 'nâng cao, cải thiện', 'part_of_speech' => 'verb'],
                ],
                'travel' => [
                    ['word' => '护照', 'phonetic' => 'hùzhào', 'meaning_vi' => 'hộ chiếu', 'part_of_speech' => 'noun'],
                    ['word' => '行李箱', 'phonetic' => 'xínglǐxiāng', 'meaning_vi' => 'vali hành lý', 'part_of_speech' => 'noun'],
                    ['word' => '地图', 'phonetic' => 'dìtú', 'meaning_vi' => 'bản đồ', 'part_of_speech' => 'noun'],
                    ['word' => '地铁', 'phonetic' => 'dìtiě', 'meaning_vi' => 'tàu điện ngầm', 'part_of_speech' => 'noun'],
                    ['word' => '城市', 'phonetic' => 'chéngshì', 'meaning_vi' => 'thành phố', 'part_of_speech' => 'noun'],
                    ['word' => '文化', 'phonetic' => 'wénhuà', 'meaning_vi' => 'văn hóa', 'part_of_speech' => 'noun'],
                ],
                'daily' => [
                    ['word' => '习惯', 'phonetic' => 'xíguàn', 'meaning_vi' => 'thói quen, quen thuộc', 'part_of_speech' => 'noun'],
                    ['word' => '方便', 'phonetic' => 'fāngbiàn', 'meaning_vi' => 'tiện lợi', 'part_of_speech' => 'adjective'],
                    ['word' => '环境', 'phonetic' => 'huánjìng', 'meaning_vi' => 'môi trường', 'part_of_speech' => 'noun'],
                    ['word' => '健康', 'phonetic' => 'jiànkāng', 'meaning_vi' => 'sức khỏe, khỏe mạnh', 'part_of_speech' => 'adjective'],
                    ['word' => '变化', 'phonetic' => 'biànhuà', 'meaning_vi' => 'thay đổi, biến hóa', 'part_of_speech' => 'noun'],
                    ['word' => '影响', 'phonetic' => 'yǐngxiǎng', 'meaning_vi' => 'ảnh hưởng', 'part_of_speech' => 'verb'],
                ],
                'food' => [
                    ['word' => '菜单', 'phonetic' => 'càidān', 'meaning_vi' => 'thực đơn', 'part_of_speech' => 'noun'],
                    ['word' => '甜', 'phonetic' => 'tián', 'meaning_vi' => 'ngọt', 'part_of_speech' => 'adjective'],
                    ['word' => '新鲜', 'phonetic' => 'xīnxiān', 'meaning_vi' => 'tươi mới', 'part_of_speech' => 'adjective'],
                    ['word' => '饮料', 'phonetic' => 'yǐnliào', 'meaning_vi' => 'đồ uống, nước giải khát', 'part_of_speech' => 'noun'],
                    ['word' => '啤酒', 'phonetic' => 'píjiǔ', 'meaning_vi' => 'bia', 'part_of_speech' => 'noun'],
                    ['word' => '厨房', 'phonetic' => 'chúfáng', 'meaning_vi' => 'nhà bếp', 'part_of_speech' => 'noun'],
                ],
            ],
            'HSK4' => [
                'work' => [
                    ['word' => '经验', 'phonetic' => 'jīngyàn', 'meaning_vi' => 'kinh nghiệm', 'part_of_speech' => 'noun'],
                    ['word' => '负责', 'phonetic' => 'fùzé', 'meaning_vi' => 'phụ trách, chịu trách nhiệm', 'part_of_speech' => 'verb'],
                    ['word' => '计划', 'phonetic' => 'jìhuà', 'meaning_vi' => 'kế hoạch', 'part_of_speech' => 'noun'],
                    ['word' => '效率', 'phonetic' => 'xiàolǜ', 'meaning_vi' => 'hiệu suất', 'part_of_speech' => 'noun'],
                    ['word' => '竞争', 'phonetic' => 'jìngzhēng', 'meaning_vi' => 'cạnh tranh', 'part_of_speech' => 'verb'],
                    ['word' => '成功', 'phonetic' => 'chénggōng', 'meaning_vi' => 'thành công', 'part_of_speech' => 'verb'],
                    ['word' => '讨论', 'phonetic' => 'tǎolùn', 'meaning_vi' => 'thảo luận', 'part_of_speech' => 'verb'],
                    ['word' => '专业', 'phonetic' => 'zhuānyè', 'meaning_vi' => 'chuyên ngành, chuyên nghiệp', 'part_of_speech' => 'noun'],
                ],
                'daily' => [
                    ['word' => '适应', 'phonetic' => 'shìyìng', 'meaning_vi' => 'thích nghi', 'part_of_speech' => 'verb'],
                    ['word' => '坚持', 'phonetic' => 'jiānchí', 'meaning_vi' => 'kiên trì', 'part_of_speech' => 'verb'],
                    ['word' => '压力', 'phonetic' => 'yālì', 'meaning_vi' => 'áp lực', 'part_of_speech' => 'noun'],
                    ['word' => '态度', 'phonetic' => 'tàidu', 'meaning_vi' => 'thái độ', 'part_of_speech' => 'noun'],
                    ['word' => '丰富', 'phonetic' => 'fēngfù', 'meaning_vi' => 'phong phú', 'part_of_speech' => 'adjective'],
                    ['word' => '保护', 'phonetic' => 'bǎohù', 'meaning_vi' => 'bảo vệ', 'part_of_speech' => 'verb'],
                    ['word' => '节约', 'phonetic' => 'jiéyuē', 'meaning_vi' => 'tiết kiệm', 'part_of_speech' => 'verb'],
                    ['word' => '交流', 'phonetic' => 'jiāoliú', 'meaning_vi' => 'giao lưu, trao đổi', 'part_of_speech' => 'verb'],
                ],
                'travel' => [
                    ['word' => '风景', 'phonetic' => 'fēngjǐng', 'meaning_vi' => 'phong cảnh', 'part_of_speech' => 'noun'],
                    ['word' => '交通', 'phonetic' => 'jiāotōng', 'meaning_vi' => 'giao thông', 'part_of_speech' => 'noun'],
                    ['word' => '航班', 'phonetic' => 'hángbān', 'meaning_vi' => 'chuyến bay', 'part_of_speech' => 'noun'],
                    ['word' => '导游', 'phonetic' => 'dǎoyóu', 'meaning_vi' => 'hướng dẫn viên du lịch', 'part_of_speech' => 'noun'],
                    ['word' => '出发', 'phonetic' => 'chūfā', 'meaning_vi' => 'xuất phát', 'part_of_speech' => 'verb'],
                    ['word' => '签证', 'phonetic' => 'qiānzhèng', 'meaning_vi' => 'thị thực (visa)', 'part_of_speech' => 'noun'],
                    ['word' => '纪念品', 'phonetic' => 'jìniànpǐn', 'meaning_vi' => 'quà lưu niệm', 'part_of_speech' => 'noun'],
                    ['word' => '热闹', 'phonetic' => 'rènao', 'meaning_vi' => 'náo nhiệt, sôi động', 'part_of_speech' => 'adjective'],
                ],
            ],
        ];

        $this->seedLanguageVocab($zh->id, $zhLevelModels, $zhTopics, $chineseData);

        Cache::forget(Language::CATALOG_CACHE_KEY);
    }

    private function seedLanguageVocab(int $languageId, array $levelModels, array $topicModels, array $dataByLevel): void
    {
        foreach ($dataByLevel as $levelCode => $topics) {
            $level = $levelModels[$levelCode] ?? null;
            if (! $level) {
                continue;
            }

            foreach ($topics as $topicKey => $words) {
                $topic = $topicModels[$topicKey] ?? null;
                if (! $topic) {
                    continue;
                }

                foreach ($words as $item) {
                    Vocabulary::updateOrCreate(
                        [
                            'language_id' => $languageId,
                            'level_id' => $level->id,
                            'topic_id' => $topic->id,
                            'word' => $item['word'],
                        ],
                        [
                            'phonetic' => $item['phonetic'],
                            'meaning_vi' => $item['meaning_vi'],
                            'part_of_speech' => $item['part_of_speech'],
                        ]
                    );
                }
            }
        }
    }
}
