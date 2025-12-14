<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>UCLM Lost and Found Landing Page</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;900&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>
<style>
        .material-symbols-outlined {
            font-variation-settings:
            'FILL' 0,
            'wght' 400,
            'GRAD' 0,
            'opsz' 24
        }
    </style>
<script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "#137fec",
              "background-light": "#f6f7f8",
              "background-dark": "#101922",
            },
            fontFamily: {
              "display": ["Inter", "sans-serif"]
            },
            borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
          },
        },
      }
    </script>
</head>
<body class="font-display bg-background-light dark:bg-background-dark">
<div class="relative flex h-auto min-h-screen w-full flex-col group/design-root overflow-x-hidden">
<div class="layout-container flex h-full grow flex-col">
<div class="px-4 md:px-10 lg:px-20 xl:px-40 flex flex-1 justify-center py-5">
<div class="layout-content-container flex flex-col max-w-[960px] flex-1">
<!-- TopNavBar -->
<header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-gray-200 dark:border-gray-700 px-4 sm:px-10 py-3">
<div class="flex items-center gap-4 text-gray-900 dark:text-white">
<div class="size-6 text-primary">
<svg fill="none" viewbox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
<path d="M4 42.4379C4 42.4379 14.0962 36.0744 24 41.1692C35.0664 46.8624 44 42.2078 44 42.2078L44 7.01134C44 7.01134 35.068 11.6577 24.0031 5.96913C14.0971 0.876274 4 7.27094 4 7.27094L4 42.4379Z" fill="currentColor"></path>
</svg>
</div>
<h2 class="text-lg font-bold leading-tight tracking-[-0.015em]">UCLM Lost and Found</h2>
</div>
<div class="hidden md:flex flex-1 justify-end gap-8">
<div class="flex items-center gap-9">
<a class="text-sm font-medium leading-normal text-gray-800 dark:text-gray-300 hover:text-primary dark:hover:text-primary" href="#">Browse Items</a>
<a class="text-sm font-medium leading-normal text-gray-800 dark:text-gray-300 hover:text-primary dark:hover:text-primary" href="#">How It Works</a>
<a class="text-sm font-medium leading-normal text-gray-800 dark:text-gray-300 hover:text-primary dark:hover:text-primary" href="#">FAQ</a>
<a class="text-sm font-medium leading-normal text-gray-800 dark:text-gray-300 hover:text-primary dark:hover:text-primary" href="#">Contact</a>
</div>
<button class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-primary/90 transition-colors">
<span class="truncate">Login / Sign Up</span>
</button>
</div>
</header>
<!-- HeroSection -->
<div class="w-full mt-5">
<div class="@container">
<div class="@[480px]:p-4">
<div class="flex min-h-[480px] flex-col gap-6 bg-cover bg-center bg-no-repeat @[480px]:gap-8 @[480px]:rounded-xl items-center justify-center p-4" data-alt="Faint, abstract background image of a university campus building" style='background-image: linear-gradient(rgba(0, 0, 0, 0.2) 0%, rgba(0, 0, 0, 0.5) 100%), url("https://lh3.googleusercontent.com/aida-public/AB6AXuAg85yIO3OtSLwAJ-rl2Gk5JXasP1T2FaifuzdGp0lcFKGh4ChG6ArfxG5J1KaOG0Q9tVJSgg5iBajHC-UwslvlNgJAmEHmPkHUwEIud3Qhc3XFb_Rm4WM38ukgGO76uJAjkGAidXOtOp-9vS0uyyQ7DH8AhuKcAi8mXfNSn2LoR8RciMyLFA4417wWErX9Hb5gx724U_KwGgoI2fGYQm_RJlcR_zsbUejga98KQIVj2XpqovbMOMgPPepXPLHzulfeEAgMHN2cOwI");'>
<div class="flex flex-col gap-2 text-center">
<h1 class="text-white text-4xl font-black leading-tight tracking-[-0.033em] @[480px]:text-5xl @[480px]:font-black @[480px]:leading-tight @[480px]:tracking-[-0.033em]">
                                            Lost Something at UCLM?
                                        </h1>
<h2 class="text-white/90 text-sm font-normal leading-normal @[480px]:text-base @[480px]:font-normal @[480px]:leading-normal">
                                            Reuniting students with their belongings. Search our database or report an item below.
                                        </h2>
</div>
<label class="flex flex-col min-w-40 h-14 w-full max-w-[480px] @[480px]:h-16">
<div class="flex w-full flex-1 items-stretch rounded-lg h-full">
<div class="text-gray-500 flex border border-gray-200 dark:border-gray-700 bg-white dark:bg-background-dark items-center justify-center pl-[15px] rounded-l-lg border-r-0">
<span class="material-symbols-outlined">search</span>
</div>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-gray-900 dark:text-white focus:outline-0 focus:ring-0 border border-gray-200 dark:border-gray-700 bg-white dark:bg-background-dark focus:border-primary dark:focus:border-primary h-full placeholder:text-gray-500 dark:placeholder:text-gray-400 px-[15px] rounded-r-none border-r-0 pr-2 rounded-l-none border-l-0 pl-2 text-sm font-normal leading-normal @[480px]:text-base @[480px]:font-normal @[480px]:leading-normal" placeholder="Search for a lost item (e.g., 'blue water bottle', 'iPhone')" value=""/>
<div class="flex items-center justify-center rounded-r-lg border-l-0 border border-gray-200 dark:border-gray-700 bg-white dark:bg-background-dark pr-[7px]">
<button class="flex min-w-[84px] max-w-[480px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 @[480px]:h-12 @[480px]:px-5 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] @[480px]:text-base @[480px]:font-bold @[480px]:leading-normal @[480px]:tracking-[0.015em] hover:bg-primary/90 transition-colors">
<span class="truncate">Search</span>
</button>
</div>
</div>
</label>
</div>
</div>
</div>
</div>
<!-- FeatureSection -->
<div class="flex flex-col gap-10 px-4 py-10 @container">
<div class="flex flex-col gap-4">
<h1 class="text-gray-900 dark:text-white tracking-light text-[32px] font-bold leading-tight @[480px]:text-4xl @[480px]:font-black @[480px]:leading-tight @[480px]:tracking-[-0.033em] max-w-[720px]">
                                What would you like to do?
                            </h1>
<p class="text-gray-800 dark:text-gray-300 text-base font-normal leading-normal max-w-[720px]">Select one of the options below to get started.</p>
</div>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
<div class="flex flex-1 gap-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-background-dark p-6 flex-col hover:border-primary dark:hover:border-primary transition-colors cursor-pointer">
<div class="text-primary">
<span class="material-symbols-outlined text-3xl">search</span>
</div>
<div class="flex flex-col gap-1">
<h2 class="text-gray-900 dark:text-white text-lg font-bold leading-tight">I Lost Something</h2>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Fill out a form to report a lost item. We'll notify you if it's found.</p>
</div>
</div>
<div class="flex flex-1 gap-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-background-dark p-6 flex-col hover:border-primary dark:hover:border-primary transition-colors cursor-pointer">
<div class="text-primary">
<span class="material-symbols-outlined text-3xl">add_box</span>
</div>
<div class="flex flex-col gap-1">
<h2 class="text-gray-900 dark:text-white text-lg font-bold leading-tight">I Found Something</h2>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Help a fellow student by reporting an item you've found on campus.</p>
</div>
</div>
</div>
</div>
<!-- SectionHeader -->
<h2 class="text-gray-900 dark:text-white text-[22px] font-bold leading-tight tracking-[-0.015em] px-4 pb-3 pt-5">Recently Found Items</h2>
<!-- ImageGrid -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4">
<div class="flex flex-col gap-3 pb-3">
<div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg" data-alt="Black backpack with silver zippers" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuA4tyGmV01gWuDeeiLrfDSNwFcVK-Z5qdO2MyQQD7aPj25JY348Z8kDDQ7Mtmv8OhIQl_a6y3oEFKJR0tdAkVddThNCSXhPAYFJz6kP6tu-CDJXFoptm_ot6U_WVwzgIS1cOyfrHJwhK8PhbFR6rZBxhymj_F0xRPOJCOBE82i3n5DcW5-XQwArfGyD0YypgMSJLBZlmeS26mHcZA30NyZbsbHWQctsJLKJp6bmrtkGDruj1E23r3AFZ-hHoSqt0GdRP96e7skH9xU");'></div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Black Backpack</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Category: Bags</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Found: Oct 26</p>
</div>
</div>
<div class="flex flex-col gap-3 pb-3">
<div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg" data-alt="White wireless over-ear headphones on a plain background" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDIgAbEVQ71d3SoLqWuuVZxsrzO1RTAau7pZfEygBBsvA-CqO7lWRgnfXNniem29Hh-7C6-rjXR6ULGpvt-N_OPT9nvA_AgzhpBxsBQqm-Wj19I0b76mIk0KFMAqcSU_qmZnXYl0V1MOGkB1_uureN1SZKpNSxC1wuSUo7wvjHb6HAUnW2GEn7L6Zpl6JY3Eh5u54DrUbpwbIFEu3iADIkeWSGjpIoYa9FPz8Cg3hH2KmC044uWBEmlP4_SlaBNkxn6AYnupzkChZM");'></div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Wireless Headphones</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Category: Electronics</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Found: Oct 26</p>
</div>
</div>
<div class="flex flex-col gap-3 pb-3">
<div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg" data-alt="Blue reusable water bottle with a straw lid" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuCQOJ03GRM1XsG6oBTsqOtxoHvo2D_HqwjK6TdtgZ0bJ2dUL5QFLNTglTwJbFpSptq9xI92mYjF4jMAflkOIP1g_qmy9WKVE-zlL3LaOvYvotHRX8IK9HdpXLA6tDKAo4LqT9_d3Wb76pCO7Q5j-QqXCAjgmbSeKgU49RgKVFKfSYXj-IAlz_IKsQHT2lepcEcSliwlNnBvLpFj2OVDqkZDSb4Pu2IXsGhCiagao1nIXR3Yuv2CF_h00b21r8yyiLKQGTJAhM2cIhk");'></div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">Blue Water Bottle</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Category: Accessories</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Found: Oct 25</p>
</div>
</div>
<div class="flex flex-col gap-3 pb-3">
<div class="w-full bg-center bg-no-repeat aspect-square bg-cover rounded-lg" data-alt="A university student ID card with a lanyard" style='background-image: url("https://lh3.googleusercontent.com/aida-public/AB6AXuDHAT4PDSLue9sG0xkrwj4qJbjeCM6YJKpktmzxC8U_kaCUN3tEizQQec5sUZbr5wTr_PzLhImClQWlizxwiwiEBAV7lGO6ZOeIFZBfU7JxW0AjOR1n1Pk83DijxTpyWQw94LMyWoAJR_rXtxMTesYlNwP8yxMkbb2iKRLe2N2VsC-E8BMHpIPlK3Og1M0EEc1aSIxChf_rHFM69oH7jvrLDVI4NdIha1OQmCphdrUofSwQxPOU5mHGPwVD-RYAlEIO5XgXWbVPnh0");'></div>
<div>
<p class="text-gray-900 dark:text-white text-base font-medium leading-normal">University ID Card</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Category: IDs</p>
<p class="text-gray-500 dark:text-gray-400 text-sm font-normal leading-normal">Found: Oct 24</p>
</div>
</div>
</div>
<!-- Footer -->
<footer class="mt-10 border-t border-gray-200 dark:border-gray-700 pt-8 pb-4 px-4">
<div class="flex flex-col sm:flex-row justify-between items-center gap-4">
<p class="text-sm text-gray-500 dark:text-gray-400">© 2024 UCLM. All rights reserved.</p>
<div class="flex gap-6">
<a class="text-sm text-gray-500 dark:text-gray-400 hover:text-primary dark:hover:text-primary" href="#">Privacy Policy</a>
<a class="text-sm text-gray-500 dark:text-gray-400 hover:text-primary dark:hover:text-primary" href="#">Terms of Service</a>
</div>
</div>
</footer>
</div>
</div>
</div>
</div>
</body></html>