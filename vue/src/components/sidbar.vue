<template>
  <div class="">
    <!-- Sidebar (جهة اليمين لأن dir=rtl) -->
    <aside id="sidbar" class=" relative h-screen bg-white border-l border-gray-100 py-4">
      <div class="my-20">
        <a href="#" class="flex justify-between items-center">
          <span class="">التطبيق</span>
          <div class="icon">
            <svg
              xmlns="http://www.w3.org/2000/svg"
              fill="none"
              viewBox="0 0 24 24"
              stroke-width="1.5"
              stroke="currentColor"
              class="size-4"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3"
              />
            </svg>
          </div>
        </a>

        <nav class="nav space-y-1">
          <a
            href="#"
            class="flex items-center gap-3 text-sm px-3 py-2 rounded-lg relative overflow-hidden after:bg-blue-500"
          >
            <div class="icon bg-blue-500/50 text-blue-500 rounded-lg p-1">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-8"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0 0 12 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75Z"
                />
              </svg>
            </div>
            <span>الرئيسية</span>
          </a>
          <a
            href="#"
            class="flex items-center gap-3 text-sm px-3 py-2 rounded-lg active-sidbar relative overflow-hidden after:bg-green-500"
          >
            <div class="icon bg-green-500/50 text-green-500 rounded-lg p-1">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-6"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"
                />
              </svg>
            </div>
            <span class="">العملاء</span>
          </a>
          <a
            href="#"
            class="flex items-center gap-3 text-sm px-3 py-2 rounded-lg relative overflow-hidden after:bg-red-500"
          >
            <div class="icon bg-red-500/50 text-red-500 rounded-lg p-1">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-6"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M7.5 7.5h-.75A2.25 2.25 0 0 0 4.5 9.75v7.5a2.25 2.25 0 0 0 2.25 2.25h7.5a2.25 2.25 0 0 0 2.25-2.25v-7.5a2.25 2.25 0 0 0-2.25-2.25h-.75m-6 3.75 3 3m0 0 3-3m-3 3V1.5m6 9h.75a2.25 2.25 0 0 1 2.25 2.25v7.5a2.25 2.25 0 0 1-2.25 2.25h-7.5a2.25 2.25 0 0 1-2.25-2.25v-.75"
                />
              </svg>
            </div>
            <span class="text-nowrap">صلاحيات الوصول</span>
          </a>
          <a
            href="#"
            class="flex items-center gap-3 text-sm px-3 py-2 rounded-lg relative overflow-hidden after:bg-orange-500"
          >
            <div class="icon bg-orange-500/50 text-orange-500 rounded-lg p-1">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-6"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614m-16.5 0a3.004 3.004 0 0 1-.621-4.72l1.189-1.19A1.5 1.5 0 0 1 5.378 3h13.243a1.5 1.5 0 0 1 1.06.44l1.19 1.189a3 3 0 0 1-.621 4.72M6.75 18h3.75a.75.75 0 0 0 .75-.75V13.5a.75.75 0 0 0-.75-.75H6.75a.75.75 0 0 0-.75.75v3.75c0 .414.336.75.75.75Z"
                />
              </svg>
            </div>
            <span class="text-nowrap">الواجهات التجريبيه</span>
          </a>
          <a
            href="#"
            class="flex items-center gap-3 text-sm px-3 py-2 rounded-lg relative overflow-hidden after:bg-yellow-500"
          >
            <div class="icon bg-yellow-500/50 text-yellow-500 rounded-lg p-1">
              <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="size-6"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0M3.124 7.5A8.969 8.969 0 0 1 5.292 3m13.416 0a8.969 8.969 0 0 1 2.168 4.5"
                />
              </svg>
            </div>
            <span>الاشعارات</span>
          </a>
        </nav>
      </div>

      <div class="absolute top-4 left-4" id="sidbarshow">
        <button class="text-black rounded-full cursor-pointer">
          <svg
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
            stroke-width="1.5"
            stroke="currentColor"
            class="size-6"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"
            />
          </svg>
        </button>
      </div>
    </aside>
  </div>
</template>

<script setup>
import { onMounted } from "vue";

onMounted(() => {
  const links = document.querySelectorAll("nav a");


  const sidbarshow = document.getElementById("sidbarshow");
  const divshow =  document.querySelectorAll("nav a span");

  const sidbar =document.getElementById('sidbar')
  sidbarshow.addEventListener('click', ()=>{

  sidbar.classList.toggle('w-25')


    divshow.forEach(div => {
      div.classList.toggle('hidden')
    })

    console.log(divshow);

})



  // console.log(links)
  links.forEach((link) => {
    link.addEventListener("click", () => {
      links.forEach((l) => l.classList.remove("active-sidbar"));
      link.classList.add("active-sidbar");
    });
  });
});
const sidbarshow = document.querySelector("#sidbarshow");

console.log(sidbarshow);



// document.addEventListener('DOMContentLoaded', function() {

//     });
</script>

<style>
</style>