<script setup>
import { ref } from 'vue'
import { router, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({ apiKeys: Array, newKey: String })

const form = useForm({ name: '' })
const editing = ref(null)
const editName = ref('')

function create() {
    form.post(route('api-keys.store'), {
        preserveScroll: true,
        onSuccess: () => form.reset(),
    })
}

function startEdit(apiKey) {
    editing.value = apiKey.uuid
    editName.value = apiKey.name
}

function save(apiKey) {
    router.put(route('api-keys.update', apiKey.uuid), { name: editName.value }, {
        preserveScroll: true,
        onSuccess: () => (editing.value = null),
    })
}

function remove(apiKey) {
    if (confirm(`Supprimer "${apiKey.name}" ?`)) {
        router.delete(route('api-keys.destroy', apiKey.uuid), { preserveScroll: true })
    }
}
</script>

<template>
    <AppLayout title="Clés API">
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Clés API</h2>
        </template>

        <div class="py-12">
            <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
                <div v-if="newKey" class="bg-green-50 border border-green-300 rounded-lg p-4">
                    <p class="font-semibold text-green-800">Copie cette clé maintenant, elle ne sera plus affichée.</p>
                    <code class="block mt-2 break-all">{{ newKey }}</code>
                </div>

                <form @submit.prevent="create" class="bg-white shadow sm:rounded-lg p-6 flex gap-3">
                    <div class="flex-1">
                        <input v-model="form.name" type="text" placeholder="Nom de la clé" class="w-full rounded border-gray-300" />
                        <p v-if="form.errors.name" class="text-sm text-red-500">{{ form.errors.name }}</p>
                    </div>
                    <button type="submit" :disabled="form.processing" class="bg-green-500 hover:bg-green-700 text-white font-bold rounded px-4 py-2">
                        Créer
                    </button>
                </form>

                <div class="bg-white shadow sm:rounded-lg divide-y">
                    <p v-if="!apiKeys.length" class="p-6 text-gray-500">Aucune clé.</p>

                    <div v-for="apiKey in apiKeys" :key="apiKey.uuid" class="p-4 flex items-center gap-3">
                        <template v-if="editing === apiKey.uuid">
                            <input v-model="editName" type="text" class="flex-1 rounded border-gray-300" />
                            <button class="bg-green-500 hover:bg-green-700 text-white font-bold rounded px-3 py-1" @click="save(apiKey)">Enregistrer</button>
                            <button class="text-gray-500" @click="editing = null">Annuler</button>
                        </template>
                        <template v-else>
                            <span class="flex-1">{{ apiKey.name }}</span>
                            <button class="bg-green-500 hover:bg-green-700 text-white font-bold rounded px-3 py-1" @click="startEdit(apiKey)">Modifier</button>
                            <button class="bg-red-500 hover:bg-red-700 text-white font-bold rounded px-3 py-1" @click="remove(apiKey)">Supprimer</button>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>