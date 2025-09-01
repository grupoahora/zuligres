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
import type { Role, Permission } from '@/pages/roles/Index.vue';

// Props
const props = defineProps<{
  role: Role | null;
  open: boolean;
  allPermissions: Permission[];
}>();

// Emits
const emit = defineEmits<{
    (e: 'update:open', value: boolean): void;
}>();

// Formulario
const form = useForm({
    name: props.role?.name ?? '',
    permissions: props.role?.permissions.map(p => p.id) ?? [],
});

// Referencias
const nameInput = ref<HTMLInputElement | null>(null);

// Watch para actualizar el formulario cuando cambia el rol
// Watch para actualizar el formulario cuando cambia el rol o el estado de apertura del diálogo
watch(() => [props.role, props.open], ([newRole, newOpen]) => {
    if (newOpen && newRole && typeof newRole !== 'boolean') { // Asegurarse de que newRole es de tipo Role
        form.name = newRole.name;
        form.permissions = newRole.permissions.map((p: Permission) => p.id); // Especificar el tipo de 'p'
        form.clearErrors(); // Limpiar errores al abrir el diálogo
    } else if (!newOpen) {
        form.clearErrors();
        form.reset(); // Restablecer el formulario a sus valores iniciales cuando se cierra
    }
}, { immediate: true });

// Función para cerrar el diálogo
const closeDialog = () => {
    emit('update:open', false);
    // El reset ya se maneja en el watch de props.open
};

// Función para actualizar el cargo
const updateRole = () => {
    if (!props.role) return;

    form.patch(route('cargos.update', props.role.id), {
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
            <form @submit.prevent="updateRole" class="space-y-6">
                <DialogHeader>
                    <DialogTitle>Editar Cargo</DialogTitle>
                    <DialogDescription>
                        Actualiza la información del cargo aquí. Haz clic en guardar cuando termines.
                    </DialogDescription>
                </DialogHeader>

                <div class="space-y-4">
                    <div class="space-y-2">
                        <Label for="name">Nombre del Cargo</Label>
                        <Input
                            id="name"
                            ref="nameInput"
                            v-model="form.name"
                            placeholder="Nombre del rol"
                            :disabled="form.processing"
                        />
                        <InputError :message="form.errors.name" />
                  
                </div>
          
          <!-- Tabla de Responsabilidades -->
          <div>
            <h3>Responsabilidades</h3>
            <RolePermissionsTable
              :permissions="props.allPermissions"
              :role="props.role"
              :rolePermissions="props.role?.permissions || []"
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
                        Guardar Cambios
                    </Button>
                </DialogFooter>
            </form>
        </DialogContent>
    </Dialog>
</template>

