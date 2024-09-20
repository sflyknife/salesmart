const TRAVEL_TIME = 1000

export enum ElevatorStatus {
    Idle = 'Idle',
    Running = 'Running',
}

export enum ElevatorDirection {
    Up = 'Up',
    Down = 'Down',
}

export interface InternalControlEventHandlers {
    // Handler gets called before reaching any floor
    shouldStopAtFloor: (floor: number, direction: ElevatorDirection) => boolean

    onStop: (floor: number, direction: ElevatorDirection) => void
}

export interface InternalControl {
    getCurrentStatus(): ElevatorStatus

    getCurrentDirection(): ElevatorDirection

    getCurrentFloor(): number

    // Make elevator starting to go up, it will stop at the floor where shouldStopAtFloor returns true
    // calling this function again while elevator is running will throw an error
    startMoveUp(): void

    // Make elevator starting to go down, it will stop at the floor where shouldStopAtFloor returns true
    // calling this function again while elevator is running will throw an error
    startMoveDown(): void
}

// Helper function to mimic time passing
export function wait(round: number): Promise<void> {
    return new Promise((resolve) => {
        setTimeout(resolve, round * TRAVEL_TIME)
    })
}

export class InternalControlMock implements InternalControl {
    private status: ElevatorStatus = ElevatorStatus.Idle
    private direction: ElevatorDirection = ElevatorDirection.Up
    private floor: number = 0

    constructor(
        private eventHandlers: InternalControlEventHandlers,
        private minFloor: number,
        private maxFloor: number,
    ) {
        return this
    }

    getCurrentStatus(): ElevatorStatus {
        return this.status
    }

    getCurrentFloor(): number {
        return this.floor
    }

    getCurrentDirection(): ElevatorDirection {
        return this.direction
    }

    private async move(direction: ElevatorDirection): Promise<void> {
        if (this.status === ElevatorStatus.Running) {
            throw new Error('Elevator is already running')
        }

        this.status = ElevatorStatus.Running
        console.log(`Elevator is moving ${direction}`)

        this.direction = direction
        const delta = direction === ElevatorDirection.Up ? 1 : -1

        while (
            direction === ElevatorDirection.Up
                ? this.floor < this.maxFloor
                : this.floor > this.minFloor
        ) {
            const shouldStop = this.eventHandlers.shouldStopAtFloor(
                this.floor + delta,
                direction,
            )
            await wait(1)
            this.floor += delta

            if (shouldStop) {
                break
            }
        }

        console.log(`Elevator stopped at ${this.floor}`)
        this.status = ElevatorStatus.Idle
        this.eventHandlers.onStop(this.floor, direction)
    }

    startMoveDown(): void {
        this.move(ElevatorDirection.Down)
    }

    startMoveUp(): void {
        this.move(ElevatorDirection.Up)
    }
}
// ============================

/**
 * The following code is a simulation of an elevator system.
 */
interface InnerControlPanel {
    /**
     * Request the elevator to stop at a floor
     * @param floor The floor number to request the elevator to stop at
     */
    requestFloor(floor: number): void
}

/**
 * The external control panel for the elevator
 */
interface ExternalControlPanel {
    /**
     * Request the elevator to go up
     * @param currentFloor The current floor of the external control panel
     */
    requestUp(currentFloor: number): void

    /**
     * Request the elevator to go down
     * @param currentFloor The current floor of the external control panel
     */
    requestDown(currentFloor: number): void
}

/**
 * The elevator queue to manage the floors that the elevator should stop at
 */
interface ElevatorQueue {
    /**
     * Add a floor to the queue
     * @param floor The floor number to add to the queue
     * @param direction The direction of the elevator
     */
    addToQueue(floor: number, direction: ElevatorDirection): void

    /**
     * Check if a floor is in the queue
     * @param floor The floor number to check
     * @param direction The direction of the elevator
     */
    isInQueue(floor: number, direction: ElevatorDirection): boolean

    /**
     * Remove a floor from the queue
     * @param floor The floor number to remove
     * @param direction The direction of the elevator
     */
    removeFromQueue(floor: number, direction: ElevatorDirection): void

    /**
     * Check if there are higher floors in the queue
     * @param floor The floor number to check
     */
    hasHigherFloors(floor: number): boolean

    /**
     * Check if there are lower floors in the queue
     * @param floor The floor number to check
     */
    hasLowerFloors(floor: number): boolean

    /**
     * Execute the next action in the queue
     */
    next(): void
}

/**
 * The action simulator to simulate user actions
 */
type ActionSimulator = () => void

/**
 * The elevator queue mock class
 */
class ElevatorQueueMock implements ElevatorQueue {
    private upQueue: number[] = []
    private downQueue: number[] = []
    private internalControl: InternalControl | null = null

    /**
     * @inheritdoc
     */
    addToQueue(floor: number, direction: ElevatorDirection) {
        if (direction === ElevatorDirection.Up) {
            this.upQueue.push(floor)
        } else {
            this.downQueue.push(floor)
        }
    }

    /**
     * @inheritdoc
     */
    isInQueue(floor: number, direction: ElevatorDirection) {
        if (direction === ElevatorDirection.Up) {
            return this.upQueue.includes(floor)
        } else {
            return this.downQueue.includes(floor)
        }
    }

    /**
     * @inheritdoc
     */
    removeFromQueue(floor: number, direction: ElevatorDirection) {
        if (direction === ElevatorDirection.Up) {
            this.upQueue = this.upQueue.filter((f) => f !== floor)
        } else {
            this.downQueue = this.downQueue.filter((f) => f !== floor)
        }
    }

    /**
     * @inheritdoc
     */
    hasHigherFloors(floor: number): boolean {
        return (
            this.upQueue.some((f) => f > floor) ||
            this.downQueue.some((f) => f > floor)
        )
    }

    /**
     * @inheritdoc
     */
    hasLowerFloors(floor: number): boolean {
        return (
            this.downQueue.some((f) => f < floor) ||
            this.upQueue.some((f) => f < floor)
        )
    }

    /**
     * @inheritdoc
     */
    next() {
        if (!this.internalControl) {
            throw new Error('Internal control is not set')
        }
        // If the elevator is running, do nothing
        if (
            this.internalControl.getCurrentStatus() === ElevatorStatus.Running
        ) {
            return
        }
        const direction = this.internalControl.getCurrentDirection()
        const currentFloor = this.internalControl.getCurrentFloor()

        // If the elevator is idle, check the queue and start moving
        if (direction === ElevatorDirection.Up) {
            if (this.hasHigherFloors(currentFloor)) {
                // If there are higher floors in the queue, start moving up
                this.internalControl.startMoveUp()
            } else if (this.hasLowerFloors(currentFloor)) {
                // If there are lower floors in the queue, start moving down
                this.internalControl.startMoveDown()
                this.removeFromQueue(currentFloor, ElevatorDirection.Down)
            }
        } else {
            if (this.hasLowerFloors(currentFloor)) {
                // If there are lower floors in the queue, start moving down
                this.internalControl.startMoveDown()
            } else if (this.hasHigherFloors(currentFloor)) {
                // If there are higher floors in the queue, start moving up
                this.internalControl.startMoveUp()
                this.removeFromQueue(currentFloor, ElevatorDirection.Up)
            }
        }
    }

    /**
     * Set the internal control
     * @param internalControl
     */
    setInternalControl(internalControl: InternalControl) {
        this.internalControl = internalControl
    }
}

/**
 * The elevator event handler mock class
 */
class ElevatorEventHandlerMock implements InternalControlEventHandlers {
    constructor(
        private queue: ElevatorQueue,
        private actionSimulator: ActionSimulator | null = null,
    ) {}

    // Handler gets called before reaching any floor
    shouldStopAtFloor(floor: number, direction: ElevatorDirection) {
        const isInQueue = this.queue.isInQueue(floor, direction)

        const hasHigherFloors =
            this.queue.hasHigherFloors(floor) &&
            direction === ElevatorDirection.Up
        const hasLowerFloors =
            this.queue.hasLowerFloors(floor) &&
            direction === ElevatorDirection.Down

        // If the elevator is in the queue, or there are no higher or lower floors in the queue, stop
        const shouldStop = isInQueue || !(hasHigherFloors || hasLowerFloors)

        this.actionSimulator?.()
        return shouldStop
    }

    onStop(floor: number, direction: ElevatorDirection) {
        this.queue.removeFromQueue(floor, direction)
        this.actionSimulator?.()
        this.queue.next()
    }

    setActionSimulator(actionSimulator: ActionSimulator) {
        this.actionSimulator = actionSimulator
    }
}

/**
 * The inner control panel mock class
 */
class InnerControlPanelMock implements InnerControlPanel {
    constructor(
        private internalControl: InternalControl,
        private queue: ElevatorQueue,
    ) {}

    async requestFloor(floor: number) {
        const currentFloor = this.internalControl.getCurrentFloor()
        const currentDirection = this.internalControl.getCurrentDirection()

        if (currentDirection === ElevatorDirection.Up) {
            // If the elevator is moving up, add the floor to the up queue if it's above the current floor
            if (currentFloor < floor) {
                this.queue.addToQueue(floor, ElevatorDirection.Up)
            } else {
                this.queue.addToQueue(floor, ElevatorDirection.Down)
            }
        } else {
            // If the elevator is moving down, add the floor to the down queue if it's below the current floor
            if (currentFloor > floor) {
                this.queue.addToQueue(floor, ElevatorDirection.Down)
            } else {
                this.queue.addToQueue(floor, ElevatorDirection.Up)
            }
        }

        this.queue.next()
    }
}

class ExternalControlPanelMock implements ExternalControlPanel {
    constructor(private queue: ElevatorQueue) {}

    /**
     * @inheritdoc
     */
    async requestDown(floor: number) {
        this.queue.addToQueue(floor, ElevatorDirection.Down)

        this.queue.next()
    }

    /**
     * @inheritdoc
     */
    async requestUp(floor: number) {
        this.queue.addToQueue(floor, ElevatorDirection.Up)

        this.queue.next()
    }
}

// evan@partly.com

// ============================
// Main code
const queue = new ElevatorQueueMock()
const eventHandler = new ElevatorEventHandlerMock(queue)
const internalControl = new InternalControlMock(eventHandler, 0, 20)

queue.setInternalControl(internalControl)
const innerControlPanel = new InnerControlPanelMock(internalControl, queue)
const externalControlPanel = new ExternalControlPanelMock(queue)

// User actions
const userActionSimulator = () => {
    const floor = internalControl.getCurrentFloor()
    const direction = internalControl.getCurrentDirection()
    const hasStopped =
        internalControl.getCurrentStatus() === ElevatorStatus.Idle

    if (!hasStopped) {
        console.log('F' + floor)
    }

    if (direction === ElevatorDirection.Up) {
        switch (floor) {
            case 3:
                console.log(
                    '>>>> On F3, B Press UP from F5, C Press UP from F2',
                )
                externalControlPanel.requestUp(5) // B Press UP from F5
                externalControlPanel.requestUp(2) // C Press UP from F2
                break
            case 5:
                if (hasStopped) {
                    console.log('>>>> On F5, B is in; B Press F8')
                    innerControlPanel.requestFloor(8) // B is in, B Press F8
                }
                break
            case 8:
                if (!hasStopped) {
                    console.log('>>>> On F8, B is out')
                } else {
                    console.log('>>>> D Press DOWN from F15')
                    externalControlPanel.requestDown(15) // D Press DOWN from F15
                }
                break
            case 15:
                if (hasStopped) {
                    console.log('>>>> On F15, D is in; D Press F11')
                    console.log('>>>> The elevator shoud start moving down')
                    innerControlPanel.requestFloor(11) // D is in, D Press F11
                }
                break
            case 2:
                if (queue.isInQueue(2, ElevatorDirection.Up)) {
                    console.log('>>>> On F2, C is in')
                }
                break
        }
    } else {
        switch (floor) {
            case 11:
                // D is out
                if (hasStopped) {
                    console.log('>>>> On F11, D is out')
                }
                break
            case 9:
                if (hasStopped) {
                    console.log('>>>> On F9, A is in; A Press F0')
                    innerControlPanel.requestFloor(0) // A is in, A Press F0
                }
                break
            case 0:
                if (hasStopped) {
                    console.log('>>>> On F0, A is in')
                }
                console.log('>>>> The elevator should start moving up')
                break
        }
    }
}
eventHandler.setActionSimulator(userActionSimulator)

// Initial action
externalControlPanel.requestDown(9)
