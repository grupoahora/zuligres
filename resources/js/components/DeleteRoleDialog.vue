<script setup lang="ts">
import { ref, watch } from 'vue';
import { useForm } from '@inertiajs/vue3';

// Components
import { Button } from '@/components/ui/button';
import {
    Dialog,
    DialogClose,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';

// Tipos
import type { Role } from '@/pages/roles/Index.vue';

// Props
const props = defineProps<{
    role: Role | null;
    open: boolean;
}>();

// Emits
const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
}>();

// Formulario
const form = useForm({
    password: '',
});

// Referencias
const passwordInput = ref<HTMLInputElement | null>(null);

// Watch para el estado abierto
watch(() => props.open, (newOpen) => {
    if (!newOpen) {
        form.clearErrors();
        form.reset();
    }
}, { immediate: true });

// Función para cerrar el diálogo
const closeDialog = () => {
    emit('update:open', false);
};

// Función para eliminar el rol
const deleteRole = () => {
    if (!props.role) return;
    
    form.delete(route('cargos.destroy', props.role.id), {
        preserveScroll: true,
        onSuccess: () => {
            closeDialog();
        },
        onError: () => {
            passwordInput.value?.focus();
        },
        onFinish: () => {
            form.reset();
        },
    });
};
</script>

<template>
    <Dialog :open="open" @update:open="closeDialog">
        <DialogContent class="max-h-screen overflow-y-auto sm:max-w-lg">
            <form @submit.prevent="deleteRole" class="space-y-6">
                <DialogHeader>
                    <DialogTitle>¿Estás seguro de que quieres eliminar este rol?</DialogTitle>
                    <DialogDescription>
                        Una vez que el rol sea eliminado, todos sus recursos y datos también serán eliminados permanentemente.
                        Por favor, introduce tu contraseña para confirmar que deseas eliminar este rol permanentemente.
                    </DialogDescription>
                </DialogHeader>

                <div class="space-y-4" v-if="role">
                    <div class="rounded-lg border p-4">
                        <div class="flex justify-between">
                            <div>
                                <h4 class="font-medium">{{ role.name }}</h4>
                                <p class="text-sm text-muted-foreground">
                                    {{ role.users.length }} usuarios con este rol
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="password">Contraseña</Label>
                        <Input
                            id="password"
                            ref="passwordInput"
                            v-model="form.password"
                            type="password"
                            placeholder="Contraseña"
                            :disabled="form.processing"
                        />
                        <InputError :message="form.errors.password" />
                    </div>
                </div>

                <DialogFooter class="gap-2">
                    <DialogClose as-child>
                        <Button
                            type="button"
                            variant="secondary"
                            @click="closeDialog"
                            :disabled="form.processing"
                        >
                            Cancelar
                        </Button>
                    </DialogClose>
                    <Button
                        type="submit"
                        variant="destructive"
                        :disabled="form.processing"
                    >
                        Eliminar Rol
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>