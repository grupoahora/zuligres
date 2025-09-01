<script setup lang="ts">
import type {
  ColumnFiltersState,
  ExpandedState,
  SortingState,
  VisibilityState,
} from '@tanstack/vue-table'
import {
  createColumnHelper,
  FlexRender,
  getCoreRowModel,
  getExpandedRowModel,
  getFilteredRowModel,
  getPaginationRowModel,
  getSortedRowModel,
  useVueTable,
} from '@tanstack/vue-table'
import { ChevronDown, ChevronsUpDown } from 'lucide-vue-next'

import { h, ref, watch } from 'vue'
import { cn } from '@/lib/utils'
import { valueUpdater } from '@/components/ui/table/utils'
import { Button } from '@/components/ui/button'
import {
  DropdownMenu,
  DropdownMenuCheckboxItem,
  DropdownMenuContent,
  DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu'
import { Input } from '@/components/ui/input'
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'
import TableActions from '@/components/TableActions.vue';
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';

// Importar los nuevos componentes de diálogo
import EditRoleDialog from '@/components/EditRoleDialog.vue';
import DeleteRoleDialog from '@/components/DeleteRoleDialog.vue';
import CreateRoleDialog from '@/components/CreateRoleDialog.vue'; // Nuevo componente
import { Dialog, DialogTrigger } from '@/components/ui/dialog'; // Importar Dialog y DialogTrigger

const breadcrumbs: BreadcrumbItem[] = [
  {
    title: 'Cargos',
    href: '/cargos',
  },
];
export interface Permission {
  id: string
  name: string
}

export interface Role {
  id: string
  name: string
  permissions: Permission[]
  users: string[]
}
export interface LabelRole {
  id: string
  name: string
}
const props = defineProps<{
  roles: Role[],
  userRole: string,
  allPermissions: Permission[],
}>()


const data = ref<Role[]>(props.roles);

watch(() => props.roles, (newRoles) => {
  data.value = newRoles;
});

const labels: LabelRole[] = [
  { id: 'id', name: 'ID' },
  { id: 'name', name: 'Nombre' },
  { id: 'permissions', name: 'Permisos' },
  { id: 'users', name: 'Usuarios' },
  { id: 'actions', name: 'Acciones' },
]

// Estado para controlar la visibilidad de los diálogos
const isEditDialogOpen = ref(false);
const isDeleteDialogOpen = ref(false);
const isCreateDialogOpen = ref(false); // Nuevo estado para el diálogo de creación
const selectedRole = ref<Role | null>(null);

const columnHelper = createColumnHelper<Role>()

const columns = [
  columnHelper.accessor('id', {
    header: ({ column }) => {
      return h(Button, {
        variant: 'ghost',
        onClick: () => column.toggleSorting(column.getIsSorted() === 'asc'),
      }, () => ['ID', h(ChevronsUpDown, { class: 'ml-2 h-4 w-4' })])
    },
    cell: ({ row }) => h('div', { class: 'capitalize' }, row.getValue('id')),
  }),
  columnHelper.accessor('name', {
    header: ({ column }) => {
      return h(Button, {
        variant: 'ghost',
        onClick: () => column.toggleSorting(column.getIsSorted() === 'asc'),
      }, () => ['Cargo', h(ChevronsUpDown, { class: 'ml-2 h-4 w-4' })])
    },
    cell: ({ row }) => h('div', { class: '' }, row.getValue('name')),
  }),
  
  columnHelper.display({
    id: 'actions',
    enableHiding: false,
    cell: ({ row }) => {
      const role = row.original
      const roleActions = [
        {
          label: 'Editar',
          action: () => {
            selectedRole.value = role;
            isEditDialogOpen.value = true;
          }
        },
        {
          label: 'Eliminar',
          action: () => {
            selectedRole.value = role;
            isDeleteDialogOpen.value = true;
          }
        },
      ];

      return h('div', { class: 'relative' }, h(TableActions, {
        item: role,
        actions: roleActions,
      }))
    },
  }),
  
]

const sorting = ref<SortingState>([])
const columnFilters = ref<ColumnFiltersState>([])
const columnVisibility = ref<VisibilityState>({})
const rowSelection = ref({})
const expanded = ref<ExpandedState>({})

const table = useVueTable({
  data,
  columns,
  getCoreRowModel: getCoreRowModel(),
  getPaginationRowModel: getPaginationRowModel(),
  getSortedRowModel: getSortedRowModel(),
  getFilteredRowModel: getFilteredRowModel(),
  getExpandedRowModel: getExpandedRowModel(),
  onSortingChange: updaterOrValue => valueUpdater(updaterOrValue, sorting),
  onColumnFiltersChange: updaterOrValue => valueUpdater(updaterOrValue, columnFilters),
  onColumnVisibilityChange: updaterOrValue => valueUpdater(updaterOrValue, columnVisibility),
  onRowSelectionChange: updaterOrValue => valueUpdater(updaterOrValue, rowSelection),
  state: {
    get sorting() { return sorting.value },
    get columnFilters() { return columnFilters.value },
    get columnVisibility() { return columnVisibility.value },
    get rowSelection() { return rowSelection.value },
    get expanded() { return expanded.value },
    
  },
})

</script>

<template>

  <Head title="Roles" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl py-16 px-4">
      <div
        class="relative min-h-[100vh] flex-1 rounded-xl border border-sidebar-border/70 dark:border-sidebar-border md:min-h-min">
        <div class="p-4">
          <div class="flex gap-2 items-center py-4">
            <Input class="max-w-sm" placeholder="Filtrar por nombre..."
              :model-value="table.getColumn('name')?.getFilterValue() as string"
              @update:model-value=" table.getColumn('name')?.setFilterValue($event)" />
            <DropdownMenu>
              <DropdownMenuTrigger as-child>
                <Button variant="outline" class="ml-auto">
                  Seleccionar datos
                  <ChevronDown class="ml-2 h-4 w-4" />
                </Button>
              </DropdownMenuTrigger>
              <DropdownMenuContent align="end">
                <DropdownMenuCheckboxItem
                  v-for="column in table.getAllColumns().filter((column) => column.getCanHide())" :key="column.id"
                  class="capitalize" :model-value="column.getIsVisible()" @update:model-value="(value) => {
                    column.toggleVisibility(!!value)
                  }">
                  {{labels.find(label => label.id === column.id)?.name || column.id}}
                </DropdownMenuCheckboxItem>
              </DropdownMenuContent>
            </DropdownMenu>
            <!-- Botón para agregar nuevo cargo -->
            <Dialog :open="isCreateDialogOpen" @update:open="isCreateDialogOpen = $event">
              <DialogTrigger as-child>
                <Button variant="default" @click="isCreateDialogOpen = true">
                  Agregar cargo
                </Button>
              </DialogTrigger>
            </Dialog>
          </div>
          <div class="rounded-md border">
            <Table>
              <TableHeader>
                <TableRow v-for="headerGroup in table.getHeaderGroups()" :key="headerGroup.id">
                  <TableHead v-for="header in headerGroup.headers" :key="header.id"
                    :data-pinned="header.column.getIsPinned()" :class="cn(
                      { 'sticky bg-background/95': header.column.getIsPinned() },
                      header.column.getIsPinned() === 'left' ? 'left-0' : 'right-0',
                    )">
                    <FlexRender v-if="!header.isPlaceholder" :render="header.column.columnDef.header"
                      :props="header.getContext()" />
                  </TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                <template v-if="table.getRowModel().rows?.length">
                  <template v-for="row in table.getRowModel().rows" :key="row.id">
                    <TableRow :data-state="row.getIsSelected() && 'selected'">
                      <TableCell v-for="cell in row.getVisibleCells()" :key="cell.id"
                        :data-pinned="cell.column.getIsPinned()" :class="cn(
                          { 'sticky bg-background/95': cell.column.getIsPinned() },
                          cell.column.getIsPinned() === 'left' ? 'left-0' : 'right-0',
                        )">
                        <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
                      </TableCell>
                    </TableRow>
                  </template>
                </template>

                <TableRow v-else>
                  <TableCell :colspan="columns.length" class="h-24 text-center">
                    No results.
                  </TableCell>
                </TableRow>
              </TableBody>
            </Table>
          </div>

          <div class="flex items-center justify-end space-x-2 py-4">
            <div class="flex-1 text-sm text-muted-foreground">
              {{ table.getFilteredRowModel().rows.length }} Cargo(s) encontrado(s).
            </div>
            <div class="space-x-2">
              <Button variant="outline" size="sm" :disabled="!table.getCanPreviousPage()" @click="table.previousPage()">
                Anterior
              </Button>
              <Button variant="outline" size="sm" :disabled="!table.getCanNextPage()" @click="table.nextPage()">
                Siguiente
              </Button>
            </div>
          </div>
        </div>
      </div>
      <!-- Diálogos -->
      <EditRoleDialog :role="selectedRole" :open="isEditDialogOpen" :allPermissions="props.allPermissions"
        @update:open="isEditDialogOpen = $event" :defaultFocus="false" />

      <DeleteRoleDialog :role="selectedRole" :open="isDeleteDialogOpen" @update:open="isDeleteDialogOpen = $event" />

      <!-- Diálogo para crear nuevo rol -->
      <CreateRoleDialog :open="isCreateDialogOpen" :allPermissions="props.allPermissions"
        @update:open="isCreateDialogOpen = $event" />
    </div>


  </AppLayout>
</template>