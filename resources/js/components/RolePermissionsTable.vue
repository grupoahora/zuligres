<script setup lang="ts">
import { 
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/components/ui/table'
import { h } from 'vue'
import { Input } from '@/components/ui/input'
import { Button } from '@/components/ui/button'
import { DropdownMenu, DropdownMenuContent, DropdownMenuCheckboxItem, DropdownMenuTrigger } from '@/components/ui/dropdown-menu'
import { ChevronDown, ChevronsUpDown } from 'lucide-vue-next'
import { ref, watch } from 'vue'
import { cn } from '@/lib/utils'
import {
  createColumnHelper,
  FlexRender,
  getCoreRowModel,
  getFilteredRowModel,
  getPaginationRowModel,
  getSortedRowModel,
  useVueTable,
  type ColumnFiltersState,
  type SortingState,
  type VisibilityState,
} from '@tanstack/vue-table'
import { valueUpdater } from '@/components/ui/table/utils'

// Importar tipos
import type { Role, Permission } from '@/pages/roles/Index.vue'

const props = defineProps<{
  permissions: Permission[]
  role: Role | null
  rolePermissions: Permission[] | []
}>()

const emit = defineEmits<{
  (e: 'update:selectedPermissions', value: string[]): void;
}>();

const data: Permission[] = props.permissions

// Estados para la tabla
const sorting = ref<SortingState>([])
const columnFilters = ref<ColumnFiltersState>([])
const columnVisibility = ref<VisibilityState>({})
const rowSelection = ref({})

// Modelo para los permisos seleccionados
const selectedPermissions = ref<string[]>([]);

// Inicializar selectedPermissions con los IDs de los permisos del rol
watch(() => props.rolePermissions, (newPermissions) => {
  selectedPermissions.value = newPermissions.map(p => p.id);
}, { immediate: true });

// Helper para crear columnas
const columnHelper = createColumnHelper<Permission>()

// Definición de columnas
const columns = [
  columnHelper.accessor('name', {
    header: ({ column }) => {
      return h(Button, {
        variant: 'ghost',
        onClick: () => column.toggleSorting(column.getIsSorted() === 'asc'),
      }, () => ['Responsabilidad', h(ChevronsUpDown, { class: 'ml-2 h-4 w-4' })])
    },
    cell: ({ row }) => h('div', { class: 'capitalize' }, row.getValue('name')),
  }),
  columnHelper.display({
    id: 'status',
    header: () => h('div', 'Estado'),
    cell: ({ row }) => {
      const permission = row.original
      const isChecked = selectedPermissions.value.includes(permission.id);
      return h('input', {
        type: 'checkbox',
        checked: isChecked,
        onChange: (event: any) => {
          if (event.target.checked) {
            selectedPermissions.value.push(permission.id);
          } else {
            selectedPermissions.value = selectedPermissions.value.filter(id => id !== permission.id);
          }
          emit('update:selectedPermissions', selectedPermissions.value);
        },
      })
    },
  })
]

// Crear la tabla con TanStack
const table = useVueTable({
  data: data,
  columns,
  getCoreRowModel: getCoreRowModel(),
  getPaginationRowModel: getPaginationRowModel(),
  getSortedRowModel: getSortedRowModel(),
  getFilteredRowModel: getFilteredRowModel(),
  onSortingChange: updaterOrValue => valueUpdater(updaterOrValue, sorting),
  onColumnFiltersChange: updaterOrValue => valueUpdater(updaterOrValue, columnFilters),
  onColumnVisibilityChange: updaterOrValue => valueUpdater(updaterOrValue, columnVisibility),
  onRowSelectionChange: updaterOrValue => valueUpdater(updaterOrValue, rowSelection),
  state: {
    get sorting() { return sorting.value },
    get columnFilters() { return columnFilters.value },
    get columnVisibility() { return columnVisibility.value },
    get rowSelection() { return rowSelection.value },
  },
})
</script>

<template>
  <div class="p-4">
    <div class="flex gap-2 items-center py-4">
      <Input 
        id="filter-name"
        ref="filterNameInput"
        name="filter-name"
        class="max-w-sm" 
        placeholder="Filtrar por nombre..."
        :model-value="table.getColumn('name')?.getFilterValue() as string"
        @update:model-value="table.getColumn('name')?.setFilterValue($event)"
      />
      <DropdownMenu>
        <DropdownMenuTrigger as-child>
          <Button variant="outline" class="ml-auto">
            Seleccionar columnas
            <ChevronDown class="ml-2 h-4 w-4" />
          </Button>
        </DropdownMenuTrigger>
        <DropdownMenuContent align="end">
          <DropdownMenuCheckboxItem
            v-for="column in table.getAllColumns().filter((column) => column.getCanHide())"
            :key="column.id"
            class="capitalize"
            :model-value="column.getIsVisible()"
            @update:model-value="(value) => {
              column.toggleVisibility(!!value)
            }"
          >
            {{ column.id }}
          </DropdownMenuCheckboxItem>
        </DropdownMenuContent>
      </DropdownMenu>
    </div>
    
    <div class="rounded-md border">
      <Table>
        <TableHeader>
          <TableRow v-for="headerGroup in table.getHeaderGroups()" :key="headerGroup.id">
            <TableHead 
              v-for="header in headerGroup.headers" 
              :key="header.id"
              :data-pinned="header.column.getIsPinned()"
              :class="cn(
                { 'sticky bg-background/95': header.column.getIsPinned() },
                header.column.getIsPinned() === 'left' ? 'left-0' : 'right-0',
              )"
            >
              <FlexRender 
                v-if="!header.isPlaceholder" 
                :render="header.column.columnDef.header"
                :props="header.getContext()" 
              />
            </TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <template v-if="table.getRowModel().rows?.length">
            <TableRow 
              v-for="row in table.getRowModel().rows" 
              :key="row.id"
              :data-state="row.getIsSelected() && 'selected'"
            >
              <TableCell 
                v-for="cell in row.getVisibleCells()" 
                :key="cell.id"
                :data-pinned="cell.column.getIsPinned()"
                :class="cn(
                  { 'sticky bg-background/95': cell.column.getIsPinned() },
                  cell.column.getIsPinned() === 'left' ? 'left-0' : 'right-0',
                )"
              >
                <FlexRender 
                  :render="cell.column.columnDef.cell" 
                  :props="cell.getContext()" 
                />
              </TableCell>
            </TableRow>
          </template>
          <TableRow v-else>
            <TableCell :colspan="columns.length" class="h-24 text-center">
              No se encontraron permisos.
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </div>
    
    <div class="flex items-center justify-end space-x-2 py-4">
      <div class="flex-1 text-sm text-muted-foreground">
        {{ table.getFilteredRowModel().rows.length }} Responsabilidade(s) encontrada(s).
      </div>
      <div class="space-x-2">
        <Button
          variant="outline"
          size="sm"
          :disabled="!table.getCanPreviousPage()"
          @click="table.previousPage()"
        >
          Anterior
        </Button>
        <Button
          variant="outline"
          size="sm"
          :disabled="!table.getCanNextPage()"
          @click="table.nextPage()"
        >
          Siguiente
        </Button>
      </div>
    </div>
  </div>
</template>

