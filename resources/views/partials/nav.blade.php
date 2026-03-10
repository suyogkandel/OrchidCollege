<nav class="fixed w-full bg-white dark:bg-gray-800 shadow z-50">
<div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
<a href="/" class="font-bold text-2xl text-blue-600 dark:text-blue-400">Orchid Secondary School</a>
<div class="hidden md:flex gap-6">
<a href="/" class="hover:text-blue-600 dark:hover:text-blue-400">Home</a>
<a href="/about" class="hover:text-blue-600 dark:hover:text-blue-400">About</a>
<a href="/departments" class="hover:text-blue-600 dark:hover:text-blue-400">Departments</a>
<a href="/faculty" class="hover:text-blue-600 dark:hover:text-blue-400">Faculty</a>
<a href="/admission" class="hover:text-blue-600 dark:hover:text-blue-400">Admissions</a>
<a href="/gallery" class="hover:text-blue-600 dark:hover:text-blue-400">Gallery</a>
<a href="/contact" class="hover:text-blue-600 dark:hover:text-blue-400">Contact</a>
<a href="/dashboard" class="hover:text-blue-600 dark:hover:text-blue-400">Admin</a>
</div>
<button id="dark-toggle" class="md:hidden bg-gray-200 dark:bg-gray-700 px-3 py-1 rounded">Toggle Dark Mode</button>
</div>
</nav>
<script>
const html = document.documentElement;
const toggle = document.getElementById("dark-toggle");
toggle.addEventListener("click", () => {
    html.classList.toggle("dark");
});
</script>
