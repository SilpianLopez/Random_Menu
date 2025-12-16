<?php
// DB 연결 설정
$host = 'localhost';
$user = 'root';
$pass = '';        // 비밀번호 없음
$db   = 'menu_db';
$port = 3306;      // 기본 포트

// 데이터베이스 접속
$conn = new mysqli($host, $user, $pass, $db, $port);

// 연결 에러 체크
if ($conn->connect_error) {
    die("<h3>DB 연결 실패</h3><p>에러 메시지: " . $conn->connect_error . "</p>");
}

// DB에서 메뉴와 카테고리 가져오기 (JOIN 사용)
$sql = "SELECT c.name as category, m.name as menu 
        FROM menus m 
        JOIN categories c ON m.category_id = c.id
        ORDER BY c.id ASC";
$result = $conn->query($sql);

$menuData = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $menuData[$row['category']][] = $row['menu'];
    }
} else {
    // 데이터가 없을 경우를 대비한 디버깅용 메시지
    $debugMsg = "데이터베이스에 메뉴가 없습니다.";
}
$conn->close();

// PHP 배열을 자바스크립트용 JSON으로 변환
$jsonMenuData = json_encode($menuData, JSON_UNESCAPED_UNICODE);
?>

<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>오늘 뭐 먹지? - 랜덤 메뉴 추천</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* 한글 폰트 적용 */
        @import url('https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;700&display=swap');
        body { font-family: 'Noto Sans KR', sans-serif; }
        
        /* 애니메이션 효과 */
        .fade-in { animation: fadeIn 0.5s ease-out; }
        .slide-up { animation: slideUp 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        
        /* 제외된 항목 스타일 */
        .excluded {
            background-color: #E5E7EB !important;
            color: #9CA3AF !important;
            text-decoration: line-through;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }
    </style>
</head>
<body class="bg-orange-50 min-h-screen">

<div class="container mx-auto px-4 py-12 max-w-4xl">
    <div class="text-center mb-12 slide-up">
        <div class="inline-flex items-center gap-3 mb-4">
            <i data-lucide="utensils" class="w-12 h-12 text-orange-600"></i>
            <h1 class="text-4xl font-bold text-orange-600">오늘 뭐 먹지?</h1>
        </div>
        <p class="text-gray-600 text-lg">고민하지 말고 랜덤으로 추천받아보세요!</p>
        <p class="text-sm text-gray-500 mt-3 bg-white inline-block px-4 py-1 rounded-full shadow-sm">
            💡 카테고리나 메뉴를 <span class="text-orange-600 font-bold">우클릭</span>하면 제외할 수 있어요
        </p>
    </div>

    <div class="mb-10 slide-up" style="animation-delay: 0.1s;">
        <h2 class="text-center mb-6 text-gray-700 font-medium text-lg">
            어떤 종류를 드시고 싶나요?
            <span class="block text-sm text-gray-500 mt-1 font-normal">(선택 안 하면 모든 메뉴에서 랜덤 추천!)</span>
        </h2>
        
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4" id="category-grid"></div>
        
        <div id="excluded-categories-info" class="mt-4 text-center text-sm text-gray-500 hidden"></div>
    </div>

    <div class="text-center mb-12">
        <button id="recommend-btn" onclick="startRecommendation()" 
            class="inline-flex items-center gap-3 px-10 py-5 rounded-full text-white shadow-xl transition-all bg-gradient-to-r from-orange-500 to-red-500 hover:shadow-2xl hover:scale-105 active:scale-95 text-xl font-bold">
            <i data-lucide="shuffle" class="w-6 h-6"></i>
            <span id="btn-text">완전 랜덤 추천받기</span>
        </button>
        
        <div id="spin-loading" class="hidden inline-flex items-center gap-3 px-10 py-5 rounded-full text-white bg-gray-400 cursor-not-allowed text-xl font-bold">
            <i data-lucide="loader-2" class="w-6 h-6 animate-spin"></i>
            <span>메뉴 고르는 중...</span>
        </div>
    </div>

    <div id="result-area" class="hidden bg-white rounded-3xl shadow-2xl p-12 text-center relative overflow-hidden max-w-lg mx-auto mb-12 fade-in">
        <div class="absolute inset-0 bg-gradient-to-br from-orange-100 to-red-100 opacity-30"></div>
        <div class="relative z-10">
            <div class="inline-flex mb-6 p-4 bg-white rounded-full shadow-md">
                <i data-lucide="sparkles" class="w-10 h-10 text-orange-500"></i>
            </div>
            <h3 class="text-gray-600 mb-4 font-medium text-lg">오늘의 추천 메뉴</h3>
            <div id="recommended-menu-text" class="text-5xl font-bold text-gray-800 mb-8 tracking-tight break-keep"></div>
            <p class="text-gray-500 font-medium">맛있게 드세요! 🍽️</p>
        </div>
    </div>

    <div id="menu-list-area" class="hidden mt-12 bg-white/60 backdrop-blur-md rounded-2xl p-8 border border-white shadow-lg fade-in">
        <h3 class="text-center text-gray-700 mb-6 font-bold text-xl" id="menu-list-title">메뉴 목록</h3>
        <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3" id="menu-grid"></div>
    </div>
</div>

<script>
    // PHP에서 넘겨준 데이터를 받습니다.
    const menuData = <?php echo $jsonMenuData ? $jsonMenuData : '{}'; ?>;
    const categories = Object.keys(menuData);

    // 상태 변수들
    let selectedCategory = '';
    let excludedCategories = [];
    let excludedMenus = [];
    let isSpinning = false;

    // 페이지 로드 완료 시 실행
    document.addEventListener('DOMContentLoaded', () => {
        if (categories.length === 0) {
            alert("데이터베이스에 메뉴가 없습니다. SQL을 실행했는지 확인해주세요!");
        }
        lucide.createIcons();
        renderCategories();
    });

    // 카테고리 버튼 그리기
    function renderCategories() {
        const grid = document.getElementById('category-grid');
        grid.innerHTML = '';

        categories.forEach(cat => {
            const isExcluded = excludedCategories.includes(cat);
            const isSelected = selectedCategory === cat;
            
            const btn = document.createElement('button');
            // 스타일 클래스 적용
            btn.className = `w-full py-5 px-6 rounded-2xl transition-all relative font-bold text-lg border-2 border-transparent
                ${isExcluded 
                    ? 'excluded' 
                    : (isSelected 
                        ? 'bg-orange-500 text-white shadow-lg shadow-orange-200 scale-105 border-orange-600' 
                        : 'bg-white text-gray-700 hover:bg-orange-50 hover:border-orange-200 hover:scale-105 shadow-md')}`;
            
            let htmlContent = cat;
            if (isExcluded) {
                htmlContent += '<div class="absolute inset-0 flex items-center justify-center bg-gray-200/50 rounded-2xl"><i data-lucide="x" class="w-8 h-8 text-red-500"></i></div>';
            }
            btn.innerHTML = htmlContent;
            
            // 클릭 이벤트 (선택)
            btn.onclick = () => {
                if (!isExcluded && !isSpinning) handleCategorySelect(cat);
            };
            
            // 우클릭 이벤트 (제외)
            btn.oncontextmenu = (e) => {
                e.preventDefault();
                if (!isSpinning) toggleExcludeCategory(cat);
            };

            grid.appendChild(btn);
        });
        lucide.createIcons();
    }

    // 카테고리 선택 처리
    function handleCategorySelect(cat) {
        if (selectedCategory === cat) {
            selectedCategory = ''; // 이미 선택된거 누르면 취소
        } else {
            selectedCategory = cat;
        }
        updateButtonText();
        renderCategories();
        renderMenuList();
        document.getElementById('result-area').classList.add('hidden');
    }

    // 카테고리 제외 처리
    function toggleExcludeCategory(cat) {
        if (excludedCategories.includes(cat)) {
            excludedCategories = excludedCategories.filter(c => c !== cat);
        } else {
            excludedCategories.push(cat);
            if (selectedCategory === cat) selectedCategory = '';
        }
        renderCategories();
        updateButtonText();
        
        const info = document.getElementById('excluded-categories-info');
        if (excludedCategories.length > 0) {
            info.innerText = `제외된 카테고리: ${excludedCategories.join(', ')}`;
            info.classList.remove('hidden');
        } else {
            info.classList.add('hidden');
        }
    }

    // 버튼 텍스트 업데이트
    function updateButtonText() {
        const btnText = document.getElementById('btn-text');
        if (selectedCategory) {
            btnText.innerText = `${selectedCategory} 추천받기`;
        } else {
            btnText.innerText = '완전 랜덤 추천받기';
        }
    }

    // 추천 시작 (룰렛 돌리기)
    function startRecommendation() {
        if (isSpinning) return;

        // 추천 가능한 메뉴들 모으기
        let availableMenus = [];
        if (!selectedCategory) {
            // 전체 랜덤
            const availableCats = categories.filter(c => !excludedCategories.includes(c));
            availableCats.forEach(cat => {
                const cleanMenus = menuData[cat].filter(m => !excludedMenus.includes(m));
                availableMenus = [...availableMenus, ...cleanMenus];
            });
        } else {
            // 특정 카테고리 내 랜덤
            availableMenus = menuData[selectedCategory].filter(m => !excludedMenus.includes(m));
        }

        if (availableMenus.length === 0) {
            alert('추천할 수 있는 메뉴가 없습니다! 제외 설정을 확인해주세요.');
            return;
        }

        // 애니메이션 UI 설정
        isSpinning = true;
        const resultArea = document.getElementById('result-area');
        const resultText = document.getElementById('recommended-menu-text');
        const recommendBtn = document.getElementById('recommend-btn');
        const spinLoading = document.getElementById('spin-loading');
        
        resultArea.classList.remove('hidden');
        recommendBtn.classList.add('hidden');
        spinLoading.classList.remove('hidden');
        
        // 룰렛 효과
        let count = 0;
        const maxCount = 20; 
        
        const interval = setInterval(() => {
            const randomMenu = availableMenus[Math.floor(Math.random() * availableMenus.length)];
            resultText.innerText = randomMenu;
            count++;

            if (count >= maxCount) {
                clearInterval(interval);
                isSpinning = false;
                recommendBtn.classList.remove('hidden');
                spinLoading.classList.add('hidden');
                
                // 결과 나오면 아래 목록에서 하이라이트 표시
                if (selectedCategory) renderMenuList(randomMenu);
            }
        }, 80); 
    }

    // 하단 메뉴 목록 그리기
    function renderMenuList(highlightMenu = null) {
        const listArea = document.getElementById('menu-list-area');
        const grid = document.getElementById('menu-grid');
        const title = document.getElementById('menu-list-title');

        if (!selectedCategory) {
            listArea.classList.add('hidden');
            return;
        }

        listArea.classList.remove('hidden');
        grid.innerHTML = '';
        
        const menus = menuData[selectedCategory];
        const excludedCount = menus.filter(m => excludedMenus.includes(m)).length;
        const availableCount = menus.length - excludedCount;
        
        title.innerHTML = `${selectedCategory} 메뉴 목록 <span class="text-sm font-normal text-gray-500 ml-2">(${availableCount}개 선택 가능)</span>`;

        menus.forEach(menu => {
            const isExcluded = excludedMenus.includes(menu);
            const isHighlighted = menu === highlightMenu;

            const btn = document.createElement('button');
            btn.className = `text-center py-3 px-2 rounded-xl text-sm transition-all relative font-medium
                ${isExcluded 
                    ? 'excluded' 
                    : (isHighlighted 
                        ? 'bg-orange-100 text-orange-700 font-bold ring-2 ring-orange-500 shadow-md' 
                        : 'bg-white/80 text-gray-600 hover:bg-orange-50 hover:shadow-sm border border-gray-100')}`;
            
            btn.innerText = menu;
            if (isExcluded) {
                btn.innerHTML += '<div class="absolute inset-0 flex items-center justify-center"><i data-lucide="x" class="w-4 h-4 text-red-500"></i></div>';
            }

            // 우클릭 제외
            btn.oncontextmenu = (e) => {
                e.preventDefault();
                if (!isSpinning) {
                    if (excludedMenus.includes(menu)) {
                        excludedMenus = excludedMenus.filter(m => m !== menu);
                    } else {
                        excludedMenus.push(menu);
                    }
                    renderMenuList(highlightMenu);
                }
            };
            grid.appendChild(btn);
        });
    }
</script>
</body>
</html>