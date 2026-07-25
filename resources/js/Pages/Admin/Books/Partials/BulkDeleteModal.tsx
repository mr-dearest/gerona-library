import { useState } from "react";
import { router } from "@inertiajs/react";
import {
    Dialog,
    DialogContent,
    DialogHeader,
    DialogTitle,
    DialogFooter,
    DialogDescription,
} from "@/Components/ui/dialog";
import { Button } from "@/Components/ui/button";
import { Icon } from "@iconify/react";
import { toast } from "sonner";

interface Props {
    isOpen: boolean;
    setIsOpen: (isOpen: boolean) => void;
    selectedBookIds: number[];
    onSuccess: () => void;
}

export default function BulkDeleteModal({ isOpen, setIsOpen, selectedBookIds, onSuccess }: Props) {
    const [isConfirming, setIsConfirming] = useState(false);

    const handleClear = () => {
        setIsConfirming(true);
        router.delete(route("books.bulk-delete"), {
            data: { ids: selectedBookIds.join(",") },
            preserveScroll: true,
            onSuccess: () => {
                toast.success(`${selectedBookIds.length} books have been deleted.`);
                setIsOpen(false);
                setIsConfirming(false);
                onSuccess();
            },
            onError: () => {
                toast.error("Failed to delete selected books.");
                setIsConfirming(false);
            },
        });
    };

    return (
        <Dialog open={isOpen} onOpenChange={setIsOpen}>
            <DialogContent className="sm:max-w-md bg-white rounded-2xl border-red-100 shadow-xl shadow-stone-200/50">
                <DialogHeader>
                    <DialogTitle className="text-xl font-black text-red-600 flex items-center gap-2">
                        <Icon
                            icon="solar:danger-triangle-bold-duotone"
                            className="w-6 h-6"
                        />
                        Delete {selectedBookIds.length} Books
                    </DialogTitle>
                    <DialogDescription className="text-stone-500 font-medium pt-2">
                        Are you sure you want to permanently delete these {selectedBookIds.length} selected books and all their physical copies? This action cannot be undone.
                    </DialogDescription>
                </DialogHeader>

                <DialogFooter className="pt-4">
                    <Button
                        type="button"
                        variant="outline"
                        onClick={() => setIsOpen(false)}
                        className="rounded-xl"
                        disabled={isConfirming}
                    >
                        Cancel
                    </Button>
                    <Button
                        onClick={handleClear}
                        disabled={isConfirming}
                        className="bg-red-600 hover:bg-red-700 text-white rounded-xl"
                    >
                        {isConfirming ? "Deleting..." : "Yes, Delete Books"}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}
