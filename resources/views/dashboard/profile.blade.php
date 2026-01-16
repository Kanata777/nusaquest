 <div x-show="activePage === 'profile'" x-transition.slide.left.duration.300>
     <div class="max-w-md bg-slate-100 dark:bg-slate-800 p-6 rounded-2xl shadow">
         <h2 class="text-xl font-extrabold mb-4">Profil Saya</h2>

         <form method="POST" action="{{ route('dashboard.profile.update') }}" class="space-y-4">
             @csrf
             @method('PUT')
             <div>
                 <label class="text-sm font-semibold">Nama</label>
                 <input name="name"
                     value="{{ Auth::user()->name }}"
                     class="w-full mt-1 px-4 py-2 rounded-xl
                                       bg-white dark:bg-slate-900
                                       border border-slate-300 dark:border-slate-700">
             </div>

             <div>
                 <label class="text-sm font-semibold">Email</label>
                 <input name="email"
                     value="{{ Auth::user()->email }}"
                     class="w-full mt-1 px-4 py-2 rounded-xl
                                       bg-white dark:bg-slate-900
                                       border border-slate-300 dark:border-slate-700">
             </div>

             <button
                 class="w-full bg-emerald-500 hover:bg-emerald-600
                                   text-slate-900 font-bold py-2 rounded-xl transition">
                 Simpan Perubahan
             </button>
         </form>
     </div>
 </div>