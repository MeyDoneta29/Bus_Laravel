      <div class="w-full p-6 mx-auto">
        <div class="flex flex-wrap -mx-3">
          <div class="w-full max-w-full px-3 shrink-0 md:w-8/12 md:flex-0">
            <div class="relative flex flex-col min-w-0 break-words bg-white border-0 shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="border-black/12.5 rounded-t-2xl border-b-0 border-solid p-6 pb-0">
                <div class="flex items-center">
                  <p class="mb-0 dark:text-black/80">Edit Profile</p>
                  <button type="button" class="inline-block px-8 py-2 mb-4 ml-auto font-bold leading-normal text-center text-white align-middle transition-all ease-in bg-blue-500 border-0 rounded-lg shadow-md cursor-pointer text-xs tracking-tight-rem hover:shadow-xs hover:-translate-y-px active:opacity-85">Settings</button>
                </div>
              </div>
                <form action="{{ route('admin.employe-add') }}" method="POST" wire:submit.prevent="add">
                <div class="flex-auto p-6">
                    <p class="leading-normal uppercase dark:text-black dark:opacity-60 text-sm">User Information</p>
                    <div class="flex flex-wrap -mx-3">
                    <div class="w-full max-w-full px-3 shrink-0 md:w-6/12 md:flex-0">
                        <div class="mb-4">
                        <label for="name" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-black/80">Nom</label>
                        <input type="text" wire:model="name" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-black text-sm block w-full rounded-lg border border-gray-300 px-3 py-2 text-black outline-none" />
                        </div>
                    </div>

                    <div class="w-full max-w-full px-3 shrink-0 md:w-6/12 md:flex-0">
                        <div class="mb-4">
                        <label for="email" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-black/80">Email</label>
                        <input type="email" wire:model="email" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-black text-sm block w-full rounded-lg border border-gray-300 px-3 py-2 text-black outline-none" />
                        </div>
                    </div>
                    <div class="w-full max-w-full px-3 shrink-0 md:w-6/12 md:flex-0">
                        <div class="mb-4">
                        <label for="telephone" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-black/80">Telephone</label>
                        <input type="text" wire:model="telephone" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-black text-sm block w-full rounded-lg border border-gray-300 px-3 py-2 text-black outline-none" />
                        </div>
                    </div>
                    <div class="w-full max-w-full px-3 shrink-0 md:w-6/12 md:flex-0">
                        <div class="mb-4">
                        <label for="fonction" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-black/80">Fonction</label>
                        <select wire:model="fonction" id="fonction" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-black text-sm block w-full rounded-lg border border-gray-300 px-3 py-2 text-black outline-none">
                            <option value="">Choisir un poste</option>
                            <option value="admin">Admin</option>
                            <option value="chauffeur">Chauffeur</option>
                            <option value="receveur">Receveur</option>
                            <option value="controlleur">Contrôleur</option>
                        </select>
                        </div>
                    </div>
                    <div class="w-full max-w-full px-3 shrink-0 md:w-6/12 md:flex-0">
                        <div class="mb-4">
                        <label for="embauche" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-black/80">Date d'embauche</label>
                        <input type="date" wire:model="embauche" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-black text-sm block w-full rounded-lg border border-gray-300 px-3 py-2 text-black outline-none" />
                        </div>
                    </div>
                    </div>
                </div>

                <div class="p-6">
                    <button type="submit" class="bg-blue-500 text-black px-6 py-2 rounded shadow">Ajouter</button>
                </div>
                </form>

            </div>
          </div>


        </div>
      </div>