<section class="space-y-6">
    <button type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-8 rounded-2xl shadow-lg transform transition-all duration-300 hover:scale-105 active:scale-95 uppercase text-xs tracking-widest">
        {{ __('Excluir Conta') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium text-gray-900">
                {{ __('Tem certeza de que deseja excluir sua conta?') }}
            </h2>

            <p class="mt-1 text-sm text-gray-600">
                {{ __('Depois que sua conta for excluída, todos os seus recursos e dados serão apagados permanentemente. Digite sua senha para confirmar que deseja excluir sua conta de forma permanente.') }}
            </p>

            <div class="mt-6">
                <x-input-label for="password" value="{{ __('Senha') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-3/4 rounded-xl"
                    placeholder="{{ __('Senha') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button"
                    x-on:click="$dispatch('close')"
                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 px-6 rounded-2xl transition-all duration-300 uppercase text-xs tracking-widest">
                    {{ __('Cancelar') }}
                </button>

                <button type="submit"
                    class="ms-3 inline-flex items-center px-6 py-3 bg-red-600 border border-transparent rounded-2xl font-bold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-300 transform hover:scale-105 active:scale-95 shadow-md hover:shadow-xl">
                    {{ __('Excluir Minha Conta') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>
