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
import RolePermissionsTable from '@/components/RolePermissionsTable.vue';

// Tipos
import type { Permission } from '@/pages/roles/Index.vue';

// Props
const props = defineProps<{
  open: boolean;
  allPermissions: Permission[];
}>();

// Emits
const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
}>();

// Formulario
const form = useForm({
    name: '',
    permissions: [] as string[],
});

// Referencias
const nameInput = ref<HTMLInputElement | null>(null);

// Watch para actualizar el formulario cuando cambia el estado de apertura del diálogo
watch(() => props.open, (newOpen) => {
    if (newOpen) {
        form.reset(); // Restablecer el formulario al abrir
        form.clearErrors(); // Limpiar errores al abrir el diálogo
    } else {
        form.clearErrors();
    }
}, { immediate: true });

// Función para cerrar el diálogo
const closeDialog = () => {
    emit('update:open', false);
};

// Función para crear el cargo
const createRole = () => {
    form.post(route('cargos.store'), {
        preserveScroll: true,
        onSuccess: () => {
            closeDialog();
        },
        onError: () => {
            nameInput.value?.focus();
        },
    });
};
</script>

<template>
    <Dialog :open="open" @update:open="closeDialog">
        <DialogContent class="max-h-screen overflow-y-auto sm:max-w-lg">
            <form @submit.prevent="createRole" class="space-y-6">
                <DialogHeader>
                    <DialogTitle>Crear Nuevo Cargo</DialogTitle>
                    <DialogDescription>
                        Introduce la información para el nuevo cargo.
                    </DialogDescription>
                </DialogHeader>

                <div class="space-y-4">
                    <div class="space-y-2">
                        <Label for="name">Nombre del Cargo</Label>
                        <Input
                            id="name"
                            ref="nameInput"
                            v-model="form.name"
                            placeholder="Nombre del cargo"
                            :disabled="form.processing"
                        />
                        <InputError :message="form.errors.name" />
                    </div>
                    <!-- Tabla de Responsabilidades -->
                    <div>
                        <h3>Responsabilidades</h3>
                        <RolePermissionsTable
                            :permissions="props.allPermissions"
                            :role="null"
                            :rolePermissions="[]"
                            @update:selectedPermissions="form.permissions = $event"
                        />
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
                        :disabled="form.processing"
                    >
                        Crear Cargo
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>