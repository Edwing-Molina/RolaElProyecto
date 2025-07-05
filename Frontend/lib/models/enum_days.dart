enum DayOfWeek {
  monday(1),
  tuesday(2),
  wednesday(3),
  thursday(4),
  friday(5),
  saturday(6),
  sunday(7);

  final int value;
  const DayOfWeek(this.value);

  factory DayOfWeek.fromValue(int value) {
    return values.firstWhere((e) => e.value == value);
  }
}
